<?php

class AttendanceRequest
{
    public function getAll($departmentId = null, $status = '', $type = '')
    {
        $db = Database::connect();
        $where = [];
        $params = [];

        if ($departmentId !== null) {
            $where[] = "e.department_id = :dept_id";
            $params['dept_id'] = (int)$departmentId;
        }

        if ($status !== '' && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $where[] = "ar.status = :status";
            $params['status'] = $status;
        }

        if ($type !== '' && in_array($type, ['correction', 'overtime'], true)) {
            $where[] = "ar.request_type = :request_type";
            $params['request_type'] = $type;
        }

        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $stmt = $db->prepare("
            SELECT
                ar.*,
                e.employee_code,
                e.full_name AS employee_name,
                e.department_id,
                d.department_name,
                u.full_name AS approver_name
            FROM attendance_requests ar
            INNER JOIN employees e ON e.id = ar.employee_id
            LEFT JOIN departments d ON d.id = e.department_id
            LEFT JOIN users u ON u.id = ar.approved_by
            {$whereSql}
            ORDER BY FIELD(ar.status, 'pending', 'approved', 'rejected'), ar.created_at DESC
        ");
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByEmployee($employeeId)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT
                ar.*,
                u.full_name AS approver_name
            FROM attendance_requests ar
            LEFT JOIN users u ON u.id = ar.approved_by
            WHERE ar.employee_id = :employee_id
            ORDER BY ar.created_at DESC
        ");
        $stmt->execute(['employee_id' => (int)$employeeId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT
                ar.*,
                e.full_name AS employee_name,
                e.department_id
            FROM attendance_requests ar
            INNER JOIN employees e ON e.id = ar.employee_id
            WHERE ar.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => (int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            INSERT INTO attendance_requests (
                employee_id, request_type, work_date, check_in, check_out, overtime_hours, reason, status
            ) VALUES (
                :employee_id, :request_type, :work_date, :check_in, :check_out, :overtime_hours, :reason, 'pending'
            )
        ");

        return $stmt->execute([
            'employee_id' => (int)$data['employee_id'],
            'request_type' => $data['request_type'],
            'work_date' => $data['work_date'],
            'check_in' => $data['check_in'] ?: null,
            'check_out' => $data['check_out'] ?: null,
            'overtime_hours' => (float)($data['overtime_hours'] ?? 0),
            'reason' => $data['reason'],
        ]);
    }

    public function updateStatus($id, $status, $approvedBy)
    {
        $db = Database::connect();
        $request = $this->getById($id);
        if (!$request || $request['status'] !== 'pending') {
            return false;
        }

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("
                UPDATE attendance_requests
                SET status = :status, approved_by = :approved_by
                WHERE id = :id AND status = 'pending'
            ");
            $stmt->execute([
                'status' => $status,
                'approved_by' => (int)$approvedBy,
                'id' => (int)$id,
            ]);

            if ($stmt->rowCount() === 0) {
                $db->rollBack();
                return false;
            }

            if ($status === 'approved' && $request['request_type'] === 'correction') {
                $this->syncCorrectionToAttendance($db, $request, $approvedBy);
            }

            $db->commit();
            return true;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return false;
        }
    }

    private function syncCorrectionToAttendance(PDO $db, array $request, $approvedBy)
    {
        $employeeId = (int)$request['employee_id'];
        $workDate = $request['work_date'];
        $checkIn = $request['check_in'] ?: null;
        $checkOut = $request['check_out'] ?: null;

        $workMinutes = 0;
        if ($checkIn && $checkOut) {
            $inTs = strtotime($workDate . ' ' . $checkIn);
            $outTs = strtotime($workDate . ' ' . $checkOut);
            if ($outTs > $inTs) {
                $workMinutes = (int)round(($outTs - $inTs) / 60);
            }
        }

        $stmt = $db->prepare("
            SELECT id FROM attendances
            WHERE employee_id = :employee_id AND attendance_date = :work_date
            LIMIT 1
        ");
        $stmt->execute([
            'employee_id' => $employeeId,
            'work_date' => $workDate,
        ]);
        $existingId = (int)$stmt->fetchColumn();

        $noteText = 'Cập nhật theo đơn giải trình #' . (int)$request['id'];

        if ($existingId > 0) {
            $upd = $db->prepare("
                UPDATE attendances
                SET check_in = COALESCE(:check_in, check_in),
                    check_out = COALESCE(:check_out, check_out),
                    work_minutes = CASE WHEN :work_minutes > 0 THEN :work_minutes ELSE work_minutes END,
                    status = 'present',
                    note = CONCAT(COALESCE(note, ''), IF(COALESCE(note, '') = '', '', ' | '), :note)
                WHERE id = :id
            ");
            $upd->execute([
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'work_minutes' => $workMinutes,
                'note' => $noteText,
                'id' => $existingId,
            ]);
        } else {
            $ins = $db->prepare("
                INSERT INTO attendances (
                    employee_id, attendance_date, check_in, check_out, work_minutes, status, note, created_by
                ) VALUES (
                    :employee_id, :attendance_date, :check_in, :check_out, :work_minutes, 'present', :note, :created_by
                )
            ");
            $ins->execute([
                'employee_id' => $employeeId,
                'attendance_date' => $workDate,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'work_minutes' => $workMinutes,
                'note' => $noteText,
                'created_by' => (int)$approvedBy,
            ]);
        }
    }

    public function cancel($id, $employeeId)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            DELETE FROM attendance_requests
            WHERE id = :id AND employee_id = :employee_id AND status = 'pending'
        ");
        $stmt->execute([
            'id' => (int)$id,
            'employee_id' => (int)$employeeId,
        ]);
        return $stmt->rowCount() > 0;
    }

    public function countPending($departmentId = null)
    {
        $db = Database::connect();
        if ($departmentId !== null) {
            $stmt = $db->prepare("
                SELECT COUNT(*)
                FROM attendance_requests ar
                INNER JOIN employees e ON e.id = ar.employee_id
                WHERE ar.status = 'pending' AND e.department_id = :dept_id
            ");
            $stmt->execute(['dept_id' => (int)$departmentId]);
            return (int)$stmt->fetchColumn();
        }

        return (int)$db->query("SELECT COUNT(*) FROM attendance_requests WHERE status = 'pending'")->fetchColumn();
    }
}

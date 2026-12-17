<?php

class ShiftController extends Controller
{
    private $shiftModel;
    private $employeeModel;
    private $departmentModel;

    public function __construct()
    {
        $this->shiftModel = $this->model('Shift');
        $this->employeeModel = $this->model('Employee');
        $this->departmentModel = $this->model('Department');
    }

    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'], true)) {
            http_response_code(403);
            die('Bạn không có quyền thực hiện chức năng này.');
        }
    }

    private function validateShiftInput($post, $excludeId = null)
    {
        $shiftCode = strtoupper(trim($post['shift_code'] ?? ''));
        $shiftName = trim($post['shift_name'] ?? '');
        $startTime = trim($post['start_time'] ?? '');
        $endTime = trim($post['end_time'] ?? '');
        $graceMinutes = (int)($post['grace_minutes'] ?? 15);
        $status = $post['status'] ?? 'active';
        $description = trim($post['description'] ?? '');

        $data = [
            'shift_code' => $shiftCode,
            'shift_name' => $shiftName,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'grace_minutes' => $graceMinutes,
            'status' => $status,
            'description' => $description
        ];

        $error = '';

        if ($shiftCode === '' || $shiftName === '' || $startTime === '' || $endTime === '') {
            $error = 'Vui lòng nhập đầy đủ mã ca, tên ca, giờ bắt đầu và giờ kết thúc.';
        } elseif ($this->shiftModel->codeExists($shiftCode, $excludeId)) {
            $error = 'Mã ca "' . $shiftCode . '" đã tồn tại.';
        } elseif (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $startTime) || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $endTime)) {
            $error = 'Định dạng giờ không hợp lệ.';
        } elseif (strtotime($endTime) <= strtotime($startTime)) {
            $error = 'Giờ kết thúc ca phải lớn hơn giờ bắt đầu.';
        } elseif ($graceMinutes < 0 || $graceMinutes > 120) {
            $error = 'Số phút đi muộn cho phép phải từ 0 đến 120 phút.';
        } elseif (!in_array($status, ['active', 'inactive'], true)) {
            $error = 'Trạng thái ca không hợp lệ.';
        }

        return [$data, $error];
    }

    // Trang quản lý ca và phân ca (Admin/HR xem toàn bộ; Manager xem và phân ca trong phòng ban mình)
    public function index()
    {
        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['admin', 'hr', 'manager'], true)) {
            http_response_code(403);
            die('Bạn không có quyền thực hiện chức năng này.');
        }

        $date = trim($_GET['date'] ?? date('Y-m-d'));
        $managedDeptId = $this->getManagedDepartmentId();
        $departmentId = $managedDeptId !== null ? (string)$managedDeptId : ($_GET['department_id'] ?? '');
        $shiftId = $_GET['shift_id'] ?? '';
        $keyword = trim($_GET['keyword'] ?? '');

        if ($date !== '') {
            $dt = DateTime::createFromFormat('Y-m-d', $date);
            if (!$dt || $dt->format('Y-m-d') !== $date) {
                $date = date('Y-m-d');
            }
        }

        $shifts = $this->shiftModel->getAll();
        $activeShifts = $this->shiftModel->getAll(true);
        $assignments = $this->shiftModel->getAssignments($date, $departmentId, $shiftId, $keyword);
        $employees = $this->employeeModel->getAll('', false, $managedDeptId);
        $departments = $this->departmentModel->getAll();

        $this->view('shifts/index', [
            'shifts' => $shifts,
            'activeShifts' => $activeShifts,
            'assignments' => $assignments,
            'employees' => $employees,
            'departments' => $departments,
            'date' => $date,
            'departmentId' => $departmentId,
            'shiftId' => $shiftId,
            'keyword' => $keyword
        ]);
    }

    public function create()
    {
        $this->checkPermission();

        $this->view('shifts/create', [
            'old' => ['grace_minutes' => 15, 'status' => 'active'],
            'error' => ''
        ]);
    }

    public function store()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=shifts');
            return;
        }

        [$data, $error] = $this->validateShiftInput($_POST, null);

        if ($error !== '') {
            $this->view('shifts/create', [
                'old' => $data,
                'error' => $error
            ]);
            return;
        }

        $this->shiftModel->create($data);
        $_SESSION['success'] = 'Đã thêm ca làm việc mới.';
        $this->redirect('/?page=shifts');
    }

    public function edit()
    {
        $this->checkPermission();

        $id = (int)($_GET['id'] ?? 0);
        $shift = $id > 0 ? $this->shiftModel->getById($id) : null;

        if (!$shift) {
            die('Không tìm thấy ca làm việc.');
        }

        $this->view('shifts/edit', [
            'shift' => $shift,
            'error' => ''
        ]);
    }

    public function update()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=shifts');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->shiftModel->getById($id) : null;

        if (!$existing) {
            die('Không tìm thấy ca làm việc.');
        }

        [$data, $error] = $this->validateShiftInput($_POST, $id);

        if ($error !== '') {
            $data['id'] = $id;
            $this->view('shifts/edit', [
                'shift' => $data,
                'error' => $error
            ]);
            return;
        }

        $this->shiftModel->update($id, $data);
        $_SESSION['success'] = 'Đã cập nhật ca làm việc.';
        $this->redirect('/?page=shifts');
    }

    public function delete()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=shifts');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->shiftModel->delete($id);
            $_SESSION['success'] = 'Đã xóa ca làm việc.';
        }

        $this->redirect('/?page=shifts');
    }

    // Phân ca cho nhân viên
    public function assign()
    {
        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['admin', 'hr', 'manager'], true)) {
            http_response_code(403);
            die('Bạn không có quyền thực hiện chức năng này.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=shifts');
            return;
        }

        $employeeId = (int)($_POST['employee_id'] ?? 0);
        $shiftId = (int)($_POST['shift_id'] ?? 0);
        $startDate = trim($_POST['start_date'] ?? '');
        $endDate = trim($_POST['end_date'] ?? '');
        $note = trim($_POST['note'] ?? '');

        $startObj = DateTime::createFromFormat('Y-m-d', $startDate);
        $endObj = DateTime::createFromFormat('Y-m-d', $endDate);

        if (
            $employeeId <= 0 ||
            $shiftId <= 0 ||
            !$startObj || $startObj->format('Y-m-d') !== $startDate ||
            !$endObj || $endObj->format('Y-m-d') !== $endDate ||
            $endDate < $startDate
        ) {
            $_SESSION['error'] = 'Thông tin phân ca không hợp lệ (kiểm tra nhân viên, ca và khoảng ngày).';
            $this->redirect('/?page=shifts');
            return;
        }

        $employee = $this->employeeModel->getById($employeeId);
        if (!$employee || ($employee['employment_status'] ?? '') === 'resigned') {
            $_SESSION['error'] = 'Nhân viên không tồn tại hoặc đã nghỉ việc.';
            $this->redirect('/?page=shifts');
            return;
        }

        $managedDeptId = $this->getManagedDepartmentId();
        if ($managedDeptId !== null && (int)($employee['department_id'] ?? 0) !== $managedDeptId) {
            $_SESSION['error'] = 'Bạn chỉ được phân ca cho nhân viên thuộc phòng ban của mình.';
            $this->redirect('/?page=shifts');
            return;
        }

        $shift = $this->shiftModel->getById($shiftId);
        if (!$shift || $shift['status'] !== 'active') {
            $_SESSION['error'] = 'Ca làm việc không tồn tại hoặc đang ngừng áp dụng.';
            $this->redirect('/?page=shifts');
            return;
        }

        $days = $this->shiftModel->assignRange(
            $employeeId,
            $shiftId,
            $startDate,
            $endDate,
            $note,
            $_SESSION['user_id'] ?? null
        );

        $this->notifyEmployee(
            $employeeId,
            'Bạn được phân ca làm việc mới',
            "Ca {$shift['shift_name']} ({$shift['start_time']} - {$shift['end_time']}) từ " . date('d/m/Y', strtotime($startDate)) . ' đến ' . date('d/m/Y', strtotime($endDate)) . '.',
            '/?page=shifts&action=myShifts'
        );

        $_SESSION['success'] = "Đã phân ca {$shift['shift_name']} cho {$employee['full_name']} ({$days} ngày).";
        $redirectTo = $_POST['redirect_to'] ?? '';
        if (is_string($redirectTo) && str_starts_with($redirectTo, '/?')) {
            $this->redirect($redirectTo);
            return;
        }
        $this->redirect('/?page=shifts&date=' . urlencode($startDate));
    }

    public function deleteAssignment()
    {
        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['admin', 'hr', 'manager'], true)) {
            http_response_code(403);
            die('Bạn không có quyền thực hiện chức năng này.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=shifts');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $managedDeptId = $this->getManagedDepartmentId();
            if ($managedDeptId !== null) {
                $db = Database::connect();
                $chk = $db->prepare("
                    SELECT e.department_id
                    FROM shift_assignments sa
                    INNER JOIN employees e ON sa.employee_id = e.id
                    WHERE sa.id = :id
                    LIMIT 1
                ");
                $chk->execute(['id' => $id]);
                if ((int)$chk->fetchColumn() !== $managedDeptId) {
                    $_SESSION['error'] = 'Bạn chỉ được xóa phân ca của nhân viên thuộc phòng ban mình.';
                    $this->redirect('/?page=shifts');
                    return;
                }
            }

            $this->shiftModel->deleteAssignment($id);
            $_SESSION['success'] = 'Đã xóa phân ca.';
        }

        $redirectTo = $_POST['redirect_to'] ?? '';
        if (is_string($redirectTo) && str_starts_with($redirectTo, '/?')) {
            $this->redirect($redirectTo);
            return;
        }
        $this->redirect('/?page=shifts');
    }

    // Lịch phân ca dạng ma trận theo tuần
    public function weekly()
    {
        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['admin', 'hr', 'manager'], true)) {
            http_response_code(403);
            die('Bạn không có quyền truy cập chức năng này.');
        }

        $managedDeptId = $this->getManagedDepartmentId();
        $departmentFilter = $managedDeptId !== null
            ? $managedDeptId
            : (int)($_GET['department_id'] ?? 0);

        $weekParam = trim($_GET['week'] ?? date('Y-m-d'));
        $baseDate = DateTime::createFromFormat('Y-m-d', $weekParam) ?: new DateTime();

        $dayOfWeek = (int)$baseDate->format('N'); // 1 (Mon) .. 7 (Sun)
        $monday = (clone $baseDate)->modify('-' . ($dayOfWeek - 1) . ' days');
        $sunday = (clone $monday)->modify('+6 days');

        $weekDates = [];
        for ($i = 0; $i < 7; $i++) {
            $d = (clone $monday)->modify("+{$i} days");
            $weekDates[] = $d->format('Y-m-d');
        }

        $prevWeek = (clone $monday)->modify('-7 days')->format('Y-m-d');
        $nextWeek = (clone $monday)->modify('+7 days')->format('Y-m-d');

        $employees = $this->employeeModel->getAll('', false, $departmentFilter > 0 ? $departmentFilter : null);
        $shifts = $this->shiftModel->getAll(true);
        $departments = $this->departmentModel->getAll();

        $rawAssignments = $this->shiftModel->getWeeklyAssignments(
            $monday->format('Y-m-d'),
            $sunday->format('Y-m-d'),
            $departmentFilter > 0 ? $departmentFilter : null
        );

        $assignmentGrid = [];
        $shiftDayGrid = [];
        $dayCounts = array_fill_keys($weekDates, 0);
        $empStats = [];
        $totalScheduledHours = 0.0;

        foreach ($rawAssignments as $row) {
            $eId = (int)$row['employee_id'];
            $sId = (int)$row['shift_id'];
            $wDate = $row['work_date'];
            $assignmentGrid[$eId][$wDate] = $row;
            $shiftDayGrid[$sId][$wDate][] = $row;

            if (isset($dayCounts[$wDate])) {
                $dayCounts[$wDate]++;
            }

            $inTs = strtotime($wDate . ' ' . $row['start_time']);
            $outTs = strtotime($wDate . ' ' . $row['end_time']);
            if ($outTs <= $inTs) {
                $outTs += 86400;
            }
            $hours = round(($outTs - $inTs) / 3600, 1);

            if (!isset($empStats[$eId])) {
                $empStats[$eId] = ['count' => 0, 'hours' => 0.0];
            }
            $empStats[$eId]['count']++;
            $empStats[$eId]['hours'] += $hours;
            $totalScheduledHours += $hours;
        }

        // Bổ sung thông tin nhân viên vào shiftDayGrid
        $empLookup = [];
        foreach ($employees as $emp) {
            $empLookup[(int)$emp['id']] = $emp;
        }
        foreach ($shiftDayGrid as $sId => &$dates) {
            foreach ($dates as $wDate => &$items) {
                foreach ($items as &$item) {
                    $eInfo = $empLookup[(int)$item['employee_id']] ?? null;
                    $item['employee_name'] = $eInfo['full_name'] ?? ('NV #' . $item['employee_id']);
                    $item['employee_code'] = $eInfo['employee_code'] ?? '';
                }
            }
        }
        unset($dates, $items, $item);

        $this->view('shifts/weekly', [
            'weekDates' => $weekDates,
            'monday' => $monday->format('Y-m-d'),
            'sunday' => $sunday->format('Y-m-d'),
            'prevWeek' => $prevWeek,
            'nextWeek' => $nextWeek,
            'employees' => $employees,
            'shifts' => $shifts,
            'departments' => $departments,
            'departmentFilter' => $departmentFilter,
            'isManager' => ($managedDeptId !== null),
            'assignmentGrid' => $assignmentGrid,
            'shiftDayGrid' => $shiftDayGrid,
            'dayCounts' => $dayCounts,
            'empStats' => $empStats,
            'totalAssignments' => count($rawAssignments),
            'scheduledEmployeeCount' => count($empStats),
            'totalScheduledHours' => round($totalScheduledHours, 1),
        ]);
    }

    // AJAX: Gán ca bằng kéo-thả
    public function assignAjax()
    {
        header('Content-Type: application/json; charset=UTF-8');
        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['admin', 'hr', 'manager'], true) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Không có quyền hoặc phương thức không hợp lệ.']);
            exit;
        }

        $employeeId = (int)($_POST['employee_id'] ?? 0);
        $shiftId = (int)($_POST['shift_id'] ?? 0);
        $workDate = trim($_POST['work_date'] ?? '');

        $dateObj = DateTime::createFromFormat('Y-m-d', $workDate);
        if ($employeeId <= 0 || $shiftId <= 0 || !$dateObj || $dateObj->format('Y-m-d') !== $workDate) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Dữ liệu phân ca không hợp lệ.']);
            exit;
        }

        $employee = $this->employeeModel->getById($employeeId);
        if (!$employee || ($employee['employment_status'] ?? '') === 'resigned') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Nhân viên không tồn tại hoặc đã nghỉ việc.']);
            exit;
        }

        $managedDeptId = $this->getManagedDepartmentId();
        if ($managedDeptId !== null && (int)($employee['department_id'] ?? 0) !== $managedDeptId) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Chỉ được phân ca cho nhân viên phòng ban mình.']);
            exit;
        }

        $shift = $this->shiftModel->getById($shiftId);
        if (!$shift || $shift['status'] !== 'active') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Ca làm việc không hợp lệ.']);
            exit;
        }

        $assignment = $this->shiftModel->upsertSingleAssignment(
            $employeeId,
            $shiftId,
            $workDate,
            '',
            $_SESSION['user_id'] ?? null
        );

        echo json_encode(['success' => true, 'assignment' => $assignment]);
        exit;
    }

    // AJAX: Di chuyển ca đã xếp từ ô này sang ô khác bằng kéo-thả
    public function moveAssignment()
    {
        header('Content-Type: application/json; charset=UTF-8');
        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['admin', 'hr', 'manager'], true) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Không có quyền hoặc phương thức không hợp lệ.']);
            exit;
        }

        $sourceId = (int)($_POST['source_id'] ?? 0);
        $targetEmpId = (int)($_POST['target_employee_id'] ?? 0);
        $targetDate = trim($_POST['target_date'] ?? '');

        $dateObj = DateTime::createFromFormat('Y-m-d', $targetDate);
        if ($sourceId <= 0 || $targetEmpId <= 0 || !$dateObj || $dateObj->format('Y-m-d') !== $targetDate) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Thông tin di chuyển ca không hợp lệ.']);
            exit;
        }

        $source = $this->shiftModel->getAssignmentById($sourceId);
        if (!$source) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy ca nguồn.']);
            exit;
        }

        $targetEmp = $this->employeeModel->getById($targetEmpId);
        if (!$targetEmp || ($targetEmp['employment_status'] ?? '') === 'resigned') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Nhân viên đích không hợp lệ.']);
            exit;
        }

        $managedDeptId = $this->getManagedDepartmentId();
        if ($managedDeptId !== null && (
            (int)$source['department_id'] !== $managedDeptId ||
            (int)($targetEmp['department_id'] ?? 0) !== $managedDeptId
        )) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Chỉ được thao tác trong phòng ban của mình.']);
            exit;
        }

        if ((int)$source['employee_id'] === $targetEmpId && $source['work_date'] === $targetDate) {
            echo json_encode(['success' => true, 'unchanged' => true]);
            exit;
        }

        $assignment = $this->shiftModel->upsertSingleAssignment(
            $targetEmpId,
            (int)$source['shift_id'],
            $targetDate,
            $source['note'] ?? '',
            $_SESSION['user_id'] ?? null
        );
        $this->shiftModel->deleteAssignment($sourceId);

        echo json_encode(['success' => true, 'assignment' => $assignment]);
        exit;
    }

    // AJAX: Xóa phân ca
    public function deleteAssignmentAjax()
    {
        header('Content-Type: application/json; charset=UTF-8');
        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['admin', 'hr', 'manager'], true) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Không có quyền hoặc phương thức không hợp lệ.']);
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->shiftModel->getAssignmentById($id) : null;
        if (!$existing) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy phân ca.']);
            exit;
        }

        $managedDeptId = $this->getManagedDepartmentId();
        if ($managedDeptId !== null && (int)$existing['department_id'] !== $managedDeptId) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Chỉ được xóa ca của nhân viên phòng ban mình.']);
            exit;
        }

        $this->shiftModel->deleteAssignment($id);
        echo json_encode(['success' => true]);
        exit;
    }

    // AJAX: Lưu hàng loạt thay đổi kéo-thả sau khi người dùng bấm Xác nhận thay đổi ca
    public function saveWeeklyBatch()
    {
        header('Content-Type: application/json; charset=UTF-8');
        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['admin', 'hr', 'manager'], true) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Không có quyền hoặc phương thức không hợp lệ.']);
            exit;
        }

        $rawChanges = $_POST['changes'] ?? '[]';
        $changes = json_decode((string)$rawChanges, true);
        if (!is_array($changes) || empty($changes)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Không có thay đổi nào để lưu.']);
            exit;
        }

        $managedDeptId = $this->getManagedDepartmentId();
        $db = Database::connect();
        $applied = 0;

        try {
            $db->beginTransaction();

            foreach ($changes as $ch) {
                $op = $ch['op'] ?? '';
                if ($op === 'delete') {
                    $assignId = (int)($ch['assign_id'] ?? 0);
                    $empId = (int)($ch['employee_id'] ?? 0);
                    $workDate = trim((string)($ch['work_date'] ?? ''));

                    if ($assignId > 0) {
                        $existing = $this->shiftModel->getAssignmentById($assignId);
                        if ($existing) {
                            if ($managedDeptId !== null && (int)$existing['department_id'] !== $managedDeptId) {
                                throw new Exception('Không có quyền xóa ca ngoài phòng ban.');
                            }
                            $this->shiftModel->deleteAssignment($assignId);
                            $applied++;
                        }
                    } elseif ($empId > 0 && $workDate !== '') {
                        $emp = $this->employeeModel->getById($empId);
                        if ($emp && $managedDeptId !== null && (int)($emp['department_id'] ?? 0) !== $managedDeptId) {
                            throw new Exception('Không có quyền xóa ca ngoài phòng ban.');
                        }
                        $del = $db->prepare("DELETE FROM shift_assignments WHERE employee_id = :eid AND work_date = :wd");
                        $del->execute(['eid' => $empId, 'wd' => $workDate]);
                        $applied++;
                    }
                } elseif ($op === 'assign') {
                    $empId = (int)($ch['employee_id'] ?? 0);
                    $shiftId = (int)($ch['shift_id'] ?? 0);
                    $workDate = trim((string)($ch['work_date'] ?? ''));
                    $dateObj = DateTime::createFromFormat('Y-m-d', $workDate);

                    if ($empId <= 0 || $shiftId <= 0 || !$dateObj || $dateObj->format('Y-m-d') !== $workDate) {
                        throw new Exception('Dữ liệu phân ca không hợp lệ.');
                    }

                    $emp = $this->employeeModel->getById($empId);
                    if (!$emp || ($emp['employment_status'] ?? '') === 'resigned') {
                        throw new Exception('Nhân viên không hợp lệ hoặc đã nghỉ việc.');
                    }
                    if ($managedDeptId !== null && (int)($emp['department_id'] ?? 0) !== $managedDeptId) {
                        throw new Exception('Chỉ được phân ca cho nhân viên phòng ban mình.');
                    }

                    $shift = $this->shiftModel->getById($shiftId);
                    if (!$shift || $shift['status'] !== 'active') {
                        throw new Exception('Ca làm việc không hợp lệ.');
                    }

                    $this->shiftModel->upsertSingleAssignment(
                        $empId,
                        $shiftId,
                        $workDate,
                        '',
                        $_SESSION['user_id'] ?? null
                    );
                    $applied++;
                }
            }

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            exit;
        }

        $this->logActivity('Xác nhận thay đổi ca tuần', "Lưu {$applied} thay đổi phân ca từ bảng kéo-thả.");
        echo json_encode(['success' => true, 'applied' => $applied]);
        exit;
    }

    // AI xếp ca ngẫu nhiên cân bằng theo tuần
    public function aiAutoAssign()
    {
        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['admin', 'hr', 'manager'], true)) {
            http_response_code(403);
            die('Bạn không có quyền thực hiện chức năng này.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=shifts&action=weekly');
            return;
        }

        $weekParam = trim($_POST['week'] ?? date('Y-m-d'));
        $baseDate = DateTime::createFromFormat('Y-m-d', $weekParam) ?: new DateTime();
        $dayOfWeek = (int)$baseDate->format('N');
        $monday = (clone $baseDate)->modify('-' . ($dayOfWeek - 1) . ' days');

        $managedDeptId = $this->getManagedDepartmentId();
        $departmentFilter = $managedDeptId !== null
            ? $managedDeptId
            : (int)($_POST['department_id'] ?? 0);

        $daysMode = trim($_POST['days_mode'] ?? 'mon_sat');
        $dayCount = $daysMode === 'mon_fri' ? 5 : ($daysMode === 'all_week' ? 7 : 6);
        $overwrite = ($_POST['overwrite'] ?? '0') === '1';

        $targetDates = [];
        for ($i = 0; $i < $dayCount; $i++) {
            $targetDates[] = (clone $monday)->modify("+{$i} days")->format('Y-m-d');
        }
        $sundayStr = (clone $monday)->modify('+6 days')->format('Y-m-d');
        $mondayStr = $monday->format('Y-m-d');

        $employees = $this->employeeModel->getAll('', false, $departmentFilter > 0 ? $departmentFilter : null);
        if (empty($employees)) {
            $_SESSION['error'] = 'Không có nhân viên đang làm việc để AI xếp ca.';
            $this->redirect('/?page=shifts&action=weekly&week=' . urlencode($mondayStr) . '&department_id=' . $departmentFilter);
            return;
        }

        $allActiveShifts = $this->shiftModel->getAll(true);
        $selectedShiftIds = array_map('intval', (array)($_POST['shift_ids'] ?? []));
        $candidateShifts = array_values(array_filter($allActiveShifts, function ($sh) use ($selectedShiftIds) {
            return empty($selectedShiftIds) || in_array((int)$sh['id'], $selectedShiftIds, true);
        }));

        if (empty($candidateShifts)) {
            $_SESSION['error'] = 'Vui lòng chọn ít nhất một ca làm việc đang hoạt động.';
            $this->redirect('/?page=shifts&action=weekly&week=' . urlencode($mondayStr) . '&department_id=' . $departmentFilter);
            return;
        }

        // Lấy danh sách ngày nghỉ phép đã duyệt trong tuần để AI tự động tránh xếp ca
        $db = Database::connect();
        $leaveStmt = $db->prepare("
            SELECT employee_id, start_date, end_date
            FROM leave_requests
            WHERE status = 'approved'
              AND start_date <= :sunday
              AND end_date >= :monday
        ");
        $leaveStmt->execute(['monday' => $mondayStr, 'sunday' => $sundayStr]);
        $leaveMap = [];
        foreach ($leaveStmt->fetchAll(PDO::FETCH_ASSOC) as $lr) {
            $cur = new DateTime(max($mondayStr, $lr['start_date']));
            $end = new DateTime(min($sundayStr, $lr['end_date']));
            while ($cur <= $end) {
                $leaveMap[(int)$lr['employee_id']][$cur->format('Y-m-d')] = true;
                $cur->modify('+1 day');
            }
        }

        // Lấy các phân ca hiện có trong tuần
        $existingRaw = $this->shiftModel->getWeeklyAssignments(
            $mondayStr,
            $sundayStr,
            $departmentFilter > 0 ? $departmentFilter : null
        );
        $existingMap = [];
        $empShiftLoad = [];
        foreach ($employees as $emp) {
            $empShiftLoad[(int)$emp['id']] = 0;
        }
        foreach ($existingRaw as $row) {
            $eId = (int)$row['employee_id'];
            $existingMap[$eId][$row['work_date']] = true;
            if (!$overwrite && isset($empShiftLoad[$eId])) {
                $empShiftLoad[$eId]++;
            }
        }

        $assignedCount = 0;
        $skippedLeaveCount = 0;
        $shiftPoolCount = count($candidateShifts);

        try {
            $db->beginTransaction();

            foreach ($targetDates as $d) {
                // Xáo trộn ngẫu nhiên thứ tự ca mỗi ngày để phân bổ tự nhiên
                $dayShifts = $candidateShifts;
                shuffle($dayShifts);

                // Sắp xếp nhân viên ưu tiên người có ít ca nhất trong tuần + ngẫu nhiên khi bằng nhau
                $dayEmployees = $employees;
                shuffle($dayEmployees);
                usort($dayEmployees, function ($a, $b) use ($empShiftLoad) {
                    return ($empShiftLoad[(int)$a['id']] ?? 0) <=> ($empShiftLoad[(int)$b['id']] ?? 0);
                });

                $shiftCursor = 0;
                foreach ($dayEmployees as $emp) {
                    $empId = (int)$emp['id'];

                    if (!empty($leaveMap[$empId][$d])) {
                        $skippedLeaveCount++;
                        continue;
                    }

                    if (!$overwrite && !empty($existingMap[$empId][$d])) {
                        continue;
                    }

                    $chosenShift = $dayShifts[$shiftCursor % $shiftPoolCount];
                    $shiftCursor++;

                    $this->shiftModel->upsertSingleAssignment(
                        $empId,
                        (int)$chosenShift['id'],
                        $d,
                        'AI xếp ca ngẫu nhiên cân bằng',
                        $_SESSION['user_id'] ?? null
                    );

                    $empShiftLoad[$empId] = ($empShiftLoad[$empId] ?? 0) + 1;
                    $assignedCount++;
                }
            }

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $_SESSION['error'] = 'Không thể chạy AI xếp ca: ' . $e->getMessage();
            $this->redirect('/?page=shifts&action=weekly&week=' . urlencode($mondayStr) . '&department_id=' . $departmentFilter);
            return;
        }

        $this->logActivity(
            'AI xếp ca ngẫu nhiên',
            "AI đã xếp {$assignedCount} ca cho tuần từ " . date('d/m/Y', strtotime($mondayStr)) . " (bỏ qua {$skippedLeaveCount} ngày nghỉ phép)."
        );

        $_SESSION['success'] = "AI đã xếp ngẫu nhiên cân bằng {$assignedCount} ca trong tuần"
            . ($skippedLeaveCount > 0 ? " (tự động bỏ qua {$skippedLeaveCount} ngày nhân viên đang nghỉ phép đã duyệt)." : '.');

        $this->redirect('/?page=shifts&action=weekly&week=' . urlencode($mondayStr) . '&department_id=' . $departmentFilter);
    }

    // Lịch ca làm việc của chính nhân viên đang đăng nhập
    public function myShifts()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['hr', 'manager', 'employee'], true)) {
            http_response_code(403);
            die('Bạn không có quyền truy cập chức năng này.');
        }

        $employeeId = (int)($_SESSION['employee_id'] ?? 0);
        if ($employeeId <= 0) {
            die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
        }

        $assignments = $this->shiftModel->getByEmployee($employeeId);

        $this->view('shifts/my-shifts', [
            'assignments' => $assignments
        ]);
    }
}

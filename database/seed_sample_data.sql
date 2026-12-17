SET NAMES utf8mb4;

-- 1. Dữ liệu mẫu Phân ca làm việc tuần hiện tại (14/12/2026 - 19/12/2026)
INSERT INTO shift_assignments (employee_id, shift_id, work_date, note, assigned_by)
SELECT e.id, s.shift_id, d.work_date, 'Phân ca tuần tiêu chuẩn', 3
FROM (
    SELECT 1 AS id UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL
    SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL
    SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 14
) e
CROSS JOIN (
    SELECT '2026-12-14' AS work_date UNION ALL
    SELECT '2026-12-15' UNION ALL
    SELECT '2026-12-16' UNION ALL
    SELECT '2026-12-17' UNION ALL
    SELECT '2026-12-18' UNION ALL
    SELECT '2026-12-19'
) d
CROSS JOIN (
    SELECT 3 AS shift_id
) s
WHERE NOT EXISTS (
    SELECT 1 FROM shift_assignments sa
    WHERE sa.employee_id = e.id AND sa.work_date = d.work_date
);

-- Một số nhân viên ca sáng / ca chiều vào cuối tuần
INSERT INTO shift_assignments (employee_id, shift_id, work_date, note, assigned_by)
SELECT 14, 1, '2026-12-20', 'Trực hỗ trợ cuối tuần (Ca sáng)', 3
WHERE NOT EXISTS (
    SELECT 1 FROM shift_assignments WHERE employee_id = 14 AND work_date = '2026-12-20'
);

-- 2. Dữ liệu mẫu Giải trình chấm công & Đăng ký tăng ca (OT)
INSERT INTO attendance_requests (employee_id, request_type, work_date, check_in, check_out, overtime_hours, reason, status, approved_by) VALUES
(14, 'correction', '2026-12-15', '08:05:00', '17:10:00', 0.00, 'Quên bấm check-in buổi sáng do đi gặp khách hàng sớm', 'pending', NULL),
(14, 'overtime', '2026-12-16', NULL, NULL, 2.50, 'Tăng ca hoàn thiện báo cáo tổng kết tháng 12', 'approved', 4),
(3, 'correction', '2026-12-14', '08:00:00', '17:00:00', 0.00, 'Máy chấm công bị lỗi kết nối sáng thứ 2', 'approved', 3),
(4, 'overtime', '2026-12-17', NULL, NULL, 3.00, 'Triển khai cập nhật hệ thống ngoài giờ hành chính', 'pending', NULL),
(5, 'overtime', '2026-12-12', NULL, NULL, 2.00, 'Hỗ trợ đối soát chứng từ cuối tuần', 'approved', 4),
(6, 'correction', '2026-12-16', '08:15:00', '17:30:00', 0.00, 'Quên check-out lúc tan làm', 'pending', NULL),
(7, 'overtime', '2026-12-11', NULL, NULL, 4.00, 'Chạy chiến dịch truyền thông cuối năm', 'rejected', 3),
(1, 'overtime', '2026-12-15', NULL, NULL, 2.00, 'Xử lý hồ sơ tuyển dụng gấp', 'approved', 3);

-- 3. Dữ liệu mẫu Đơn nghỉ phép
INSERT INTO leave_requests (employee_id, start_date, end_date, reason, status, approved_by) VALUES
(14, '2026-12-22', '2026-12-23', 'Nghỉ phép giải quyết việc gia đình', 'pending', NULL),
(3, '2026-12-10', '2026-12-11', 'Nghỉ ốm có giấy xác nhận', 'approved', 4),
(4, '2026-12-24', '2026-12-25', 'Nghỉ phép năm dịp Giáng sinh', 'pending', NULL),
(6, '2026-12-03', '2026-12-03', 'Nghỉ phép cá nhân 1 ngày', 'approved', 3),
(8, '2026-12-18', '2026-12-19', 'Nghỉ phép về quê', 'pending', NULL),
(10, '2026-12-01', '2026-12-02', 'Xin nghỉ đột xuất', 'rejected', 3);

-- 4. Dữ liệu mẫu Thông báo nội bộ (Notifications)
INSERT INTO notifications (user_id, title, message, link, is_read) VALUES
(3, 'Đơn giải trình chấm công mới', 'Do Thu Ha vừa gửi đơn giải trình chấm công ngày 15/12/2026.', '/?page=attendance-requests', 0),
(3, 'Đơn đăng ký OT mới', 'Le Quang Huy vừa gửi đơn đăng ký OT 3.0 giờ ngày 17/12/2026.', '/?page=attendance-requests', 0),
(3, 'Đơn nghỉ phép mới cần duyệt', 'Do Thu Ha vừa gửi đơn nghỉ phép từ 22/12/2026 đến 23/12/2026.', '/?page=leaves', 0),
(4, 'Đơn nghỉ phép mới cần duyệt', 'Bui Tuan Kiet vừa gửi đơn nghỉ phép từ 18/12/2026 đến 19/12/2026.', '/?page=leaves', 0),
(4, 'Bạn được phân ca làm việc mới', 'Ca Hành Chính (08:00 - 17:00) từ 14/12/2026 đến 19/12/2026.', '/?page=shifts&action=myShifts', 1),
(5, 'Đơn đăng ký tăng ca (OT) đã được duyệt', 'Đơn OT 2.5 giờ ngày 16/12/2026 của bạn đã được phê duyệt.', '/?page=attendance-requests&action=myRequests', 0),
(5, 'Bạn được phân ca làm việc mới', 'Ca Hành Chính (08:00 - 17:00) từ 14/12/2026 đến 19/12/2026.', '/?page=shifts&action=myShifts', 0),
(5, 'Đã thanh toán lương tháng 11/2026', 'Phiếu lương tháng 11/2026 của bạn đã được thanh toán.', '/?page=payrolls&action=myPayrolls', 1);

-- 5. Dữ liệu mẫu Nhật ký hoạt động hệ thống (Activity Logs)
INSERT INTO activity_logs (user_id, action, description, created_at) VALUES
(3, 'Đăng nhập hệ thống', 'Tài khoản admin@workship.vn đăng nhập thành công.', '2026-12-17 08:02:15'),
(4, 'Đăng nhập hệ thống', 'Tài khoản ntrungkien1775@gmail.com đăng nhập thành công.', '2026-12-17 08:15:40'),
(5, 'Đăng nhập hệ thống', 'Tài khoản kieuhai17122007@gmail.com đăng nhập thành công.', '2026-12-17 08:20:05'),
(4, 'Duyệt đăng ký tăng ca (OT)', 'Duyệt đơn OT #2 (Do Thu Ha, ngày 16/12/2026, +2.5 giờ).', '2026-12-17 09:10:22'),
(3, 'Duyệt giải trình chấm công', 'Duyệt đơn #3 (Tran Minh Anh, ngày 14/12/2026).', '2026-12-17 09:30:11'),
(3, 'Phân ca làm việc tuần', 'Phân Ca Hành Chính tuần 14/12/2026 - 19/12/2026 cho 11 nhân viên.', '2026-12-17 10:05:00'),
(4, 'Duyệt đơn nghỉ phép', 'Duyệt đơn nghỉ phép của Tran Minh Anh (10/12/2026 - 11/12/2026).', '2026-12-17 10:25:48'),
(3, 'Từ chối đăng ký tăng ca (OT)', 'Từ chối đơn OT của Do Ngoc Mai (ngày 11/12/2026).', '2026-12-17 11:00:19'),
(4, 'Xác nhận thanh toán lương', 'Thanh toán bảng lương tháng 11/2026 cho nhân viên Do Thu Ha.', '2026-12-17 11:20:33'),
(3, 'Cập nhật vai trò tài khoản', 'Kiểm tra và duy trì phân quyền tài khoản nhân sự.', '2026-12-17 11:45:10');

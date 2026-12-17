# BÁO CÁO TỔNG HỢP CHỨC NĂNG WEBSITE WORKSHIFT
**Hệ thống Quản lý Nhân sự, Ca làm việc & Tiền lương**

---

## TÓM TẮT TỔNG QUAN

**WorkShift** là hệ thống quản trị nhân sự trực tuyến giúp doanh nghiệp quản lý tập trung toàn bộ quy trình từ hồ sơ nhân viên, hợp đồng lao động, sắp xếp ca làm việc, chấm công, xử lý đơn từ cho đến tính lương và báo cáo tài chính.

Hệ thống được phân chia rõ ràng thành **4 nhóm quyền sử dụng**, đảm bảo mỗi người dùng chỉ thấy và thao tác đúng với trách nhiệm của mình:

| Vai trò | Phạm vi & Quyền hạn chính |
| :--- | :--- |
| **Quản trị viên (Admin)** | Toàn quyền quản trị hệ thống, phân quyền tài khoản, quản lý nhân sự, hợp đồng, tiền lương, báo cáo và nhật ký hoạt động. |
| **Nhân sự (HR)** | Quản lý toàn bộ nghiệp vụ nhân sự, phòng ban, chức vụ, hợp đồng, chấm công, phân ca, duyệt đơn, tính lương và xuất báo cáo. |
| **Quản lý phòng ban** | Quản lý nhân viên, xếp ca, theo dõi chấm công và duyệt đơn nghỉ phép/tăng ca **trong phạm vi phòng ban mình phụ trách**. |
| **Nhân viên** | Sử dụng Cổng cá nhân để xem lịch làm việc, tự chấm công, gửi đơn từ (nghỉ phép, giải trình, tăng ca) và xem phiếu lương. |

---

## CHI TIẾT CÁC NHÓM CHỨC NĂNG

### 1. Đăng nhập & Bảo mật tài khoản
- **Đăng nhập / Đăng xuất:** Bảo vệ truy cập bằng email và mật khẩu; tự động ngăn đăng nhập đối với tài khoản bị khóa hoặc nhân viên đã nghỉ việc.
- **Quên mật khẩu:** Nhân viên có thể gửi yêu cầu cấp lại mật khẩu kèm ghi chú trực tiếp đến bộ phận Nhân sự / Quản trị viên ngay trên hệ thống.
- **Khôi phục tài khoản Quản trị viên:** Hỗ trợ đặt lại mật khẩu riêng cho Quản trị viên thông qua mã bảo mật chuyên biệt.
- **Thông tin tài khoản & Đổi mật khẩu:** Mọi người dùng đều có thể tự cập nhật thông tin liên hệ cá nhân và chủ động thay đổi mật khẩu.

---

### 2. Bảng điều khiển tổng quan (Dashboard)
Giao diện trang chủ tự động hiển thị số liệu phù hợp theo từng vai trò:
- **Thống kê nhanh:** Tổng nhân viên đang làm việc, tổng phòng ban, lượt chấm công trong ngày, tổng tài khoản (Quản trị/Nhân sự) hoặc số ngày công trong tháng của cá nhân.
- **Tình hình chấm công hôm nay:** Thống kê số lượng nhân viên đi làm đúng giờ, đi muộn và vắng mặt trong ngày.
- **Biểu đồ cơ cấu nhân sự:** Biểu đồ trực quan phân bổ số lượng nhân viên theo từng phòng ban.
- **Theo dõi đơn chờ duyệt:** Hiển thị số lượng đơn nghỉ phép, giải trình và tăng ca đang chờ xử lý.
- **Tổng quan lương & hợp đồng (Quản trị/Nhân sự):** Thống kê quỹ lương tháng hiện tại (đã thanh toán / chưa thanh toán) và tình trạng hợp đồng lao động.
- **Tiện ích làm việc hôm nay (Nhân viên/Quản lý/Nhân sự):** Xem nhanh ca làm việc hôm nay, trạng thái check-in/check-out và số ngày phép năm còn lại.
- **Hoạt động gần đây:** Xem nhanh các thao tác mới nhất diễn ra trên hệ thống (Quản trị/Nhân sự).

---

### 3. Quản lý Tổ chức & Nhân sự
- **Quản lý nhân viên:**
  - Tra cứu danh sách, tìm kiếm nhanh theo tên, mã nhân viên hoặc email; xem chi tiết hồ sơ nhân viên.
  - Thêm mới nhân viên: Hệ thống tự động cấp mã nhân viên kế tiếp và **tự động tạo sẵn tài khoản đăng nhập cùng mật khẩu khởi tạo**.
  - Chỉnh sửa hồ sơ và cập nhật trạng thái ngừng hoạt động khi nhân viên nghỉ việc.
- **Quản lý nhân sự tổng hợp:** Lọc và thống kê danh sách nhân sự theo phòng ban và trạng thái làm việc (đang làm việc, tạm nghỉ, đã nghỉ việc).
- **Quản lý Phòng ban & Chức vụ:** Thêm, sửa, xóa phòng ban và chức vụ; tự động chặn xóa nếu đang có nhân viên trực thuộc.
- **Quản lý Hợp đồng lao động:**
  - Theo dõi danh sách, thống kê tình trạng hợp đồng và **cảnh báo hợp đồng sắp hết hạn**; tự động chuyển trạng thái khi hợp đồng hết hạn.
  - Thêm mới, chỉnh sửa hợp đồng (tự động kiểm tra tránh trùng thời gian hiệu lực).
  - **Gia hạn hợp đồng** và lưu trữ **lịch sử gia hạn**.
  - **Ký hợp đồng hàng loạt:** Tạo hợp đồng đồng loạt cho tất cả nhân viên chưa có hợp đồng chỉ với một thao tác.

---

### 4. Quản lý Ca làm việc & Chấm công
- **Quản lý ca làm việc:**
  - Thiết lập các loại ca làm việc (mã ca, tên ca, giờ bắt đầu, giờ kết thúc, số phút đi muộn cho phép).
  - Phân ca cho nhân viên theo khoảng thời gian và tự động gửi thông báo đến nhân viên.
- **Lịch phân ca tuần trực quan (Kéo - Thả):**
  - Xem lịch làm việc của cả tuần (Thứ 2 đến Chủ nhật) dưới dạng bảng ma trận, kèm thống kê số ca và tổng giờ làm của từng nhân viên.
  - Hỗ trợ **kéo-thả** trực tiếp trên bảng để gán ca mới, đổi ca hoặc xóa ca và lưu thay đổi hàng loạt.
- **Xếp ca tự động thông minh (AI xếp ca):**
  - Tự động phân bổ ca làm việc ngẫu nhiên nhưng cân bằng số ca giữa các nhân viên trong tuần.
  - Cho phép chọn ngày làm việc trong tuần, chọn danh sách ca áp dụng, tùy chọn ghi đè lịch cũ và **tự động tránh các ngày nhân viên đã được duyệt nghỉ phép**.
- **Quản lý chấm công:**
  - Theo dõi bảng chấm công theo ngày; lọc theo từ khóa, phòng ban, trạng thái (đúng giờ, đi muộn, nửa ngày, nghỉ phép, vắng mặt).
  - Thêm, sửa, xóa bản ghi chấm công thủ công; tự động tính trạng thái đi muộn dựa trên giờ ca làm việc.
  - **Bảng công tổng hợp tháng & Xuất Excel:** Tổng hợp chi tiết ngày công, tổng công quy đổi, tổng giờ làm và giờ tăng ca đã duyệt; hỗ trợ xuất file bảng công để mở bằng Excel.

---

### 5. Quản lý Nghỉ phép, Giải trình & Tăng ca (OT)
- **Quản lý nghỉ phép:** Xem và lọc danh sách đơn nghỉ phép; phê duyệt hoặc từ chối đơn kèm thông báo tự động gửi về cho nhân viên.
- **Duyệt giải trình & Đăng ký tăng ca (OT):** Tiếp nhận, lọc và phê duyệt/từ chối đơn giải trình giờ vào/ra hoặc đơn đăng ký làm thêm giờ của nhân viên theo đúng phòng ban quản lý.

---

### 6. Quản lý Tiền lương & Báo cáo Tài chính
- **Quản lý tiền lương:**
  - Xem bảng lương theo tháng, năm và trạng thái thanh toán; tạo bảng lương đơn lẻ hoặc **tạo bảng lương hàng loạt** cho toàn bộ nhân viên đủ điều kiện.
  - **Tự động tính lương:** Tính tiền tăng ca (hệ số 1,5), bảo hiểm bắt buộc (10,5%), thuế thu nhập cá nhân lũy tiến từng phần, cộng phụ cấp, thưởng và trừ khấu trừ để ra thực nhận.
  - Chỉnh sửa bảng lương chưa thanh toán; **xác nhận thanh toán** (một chiều để bảo toàn dữ liệu) và tự động thông báo cho nhân viên.
  - **Xem & In phiếu lương chi tiết** và **xuất bảng lương ra file Excel**.
- **Báo cáo tiền lương:**
  - Thống kê quỹ lương theo tháng và so sánh chi phí lương giữa các phòng ban.
  - Biểu đồ **biến động quỹ lương 12 tháng trong năm** (xác định tháng cao nhất và tỷ lệ tăng/giảm từng tháng).
  - **Xuất báo cáo quỹ lương theo phòng ban ra file Excel**.

---

### 7. Cổng thông tin Cá nhân (Dành cho Nhân viên, Quản lý, Nhân sự)
- **Hồ sơ của tôi:** Xem thông tin cá nhân, hợp đồng hiện tại và hạn mức ngày phép năm (12 ngày/năm).
- **Ca làm việc của tôi:** Xem lịch phân ca chi tiết của bản thân.
- **Chấm công của tôi:** Tự bấm **Check-in / Check-out** hằng ngày (tự động ghi nhận đi muộn theo ca và tính số phút làm việc), xem lại lịch sử chấm công cá nhân theo tháng.
- **Giải trình & Đăng ký OT:** Gửi đơn giải trình khi quên chấm công/sai giờ hoặc đăng ký tăng ca (0,5 – 12 giờ/ngày); có thể tự hủy đơn khi đang chờ duyệt.
- **Đơn nghỉ phép:** Xem số ngày phép còn lại, gửi đơn xin nghỉ phép mới (hệ thống tự kiểm tra tránh trùng ngày hoặc vượt quá số phép) và hủy đơn đang chờ duyệt.
- **Phiếu lương của tôi:** Xem lịch sử lương hằng tháng và mở/in phiếu lương cá nhân.

---

### 8. Quản trị Hệ thống & Tiện ích hỗ trợ
- **Quản lý tài khoản người dùng:** Danh sách tài khoản, tạo tài khoản cho nhân viên chưa có tài khoản, thay đổi vai trò, khóa/mở khóa tài khoản và đặt lại mật khẩu.
- **Nhật ký hoạt động:** Lưu lại lịch sử các thao tác quan trọng trên toàn hệ thống, hỗ trợ lọc theo người dùng, từ khóa và ngày thực hiện.
- **Trung tâm thông báo:** Chuông thông báo trên thanh đầu trang giúp cập nhật tức thời các đơn mới cần duyệt, kết quả duyệt đơn, lịch ca mới, thông báo nhận lương hoặc yêu cầu cấp lại mật khẩu.
- **Tìm kiếm nhanh nhân viên:** Thanh tìm kiếm đặt cố định trên đầu trang giúp tra cứu nhân viên mọi lúc.

# 2.1.3 Hệ thống đề xuất

Cập nhật: 2025-11-06

## Tổng quan
Đề xuất một nền tảng hợp nhất để quản lý toàn bộ vòng đời đồ án tốt nghiệp theo mốc. Sinh viên nộp bài và theo dõi trạng thái theo thời gian thực; giảng viên phản hồi và chấm điểm ở cấp dự án; quản trị cấu hình kỳ học và mốc; khách có thể xem thư viện đồ án công khai.

## Nhóm người dùng
1) Sinh viên (SV)
2) Giảng viên (GVHD/GVPB)
3) Quản trị khoa/bộ môn (Admin)
4) Khách (Guest)

## Yêu cầu chức năng
Chức năng chung (SV/GV/Admin):
- Đăng ký, đăng nhập, đăng xuất; quản lý tài khoản cá nhân.
- Thông báo nội bộ theo sự kiện (đến hạn/đã phản hồi/đã chấm,…).

Sinh viên:
- Xem timeline các mốc và tiến độ theo phần trăm thời gian.
- Nộp bài theo từng mốc; thấy rõ trạng thái “Đã nộp/Chờ phản hồi/Đã phản hồi”.
- Xem phản hồi, lịch sử trao đổi; xem điểm tổng ở cấp dự án.
- Tra cứu thư viện đồ án công khai.

Giảng viên:
- Xem danh sách đồ án phụ trách; lọc theo mốc/trạng thái.
- Phản hồi trên từng submission; xác nhận hoàn thành mốc khi đạt yêu cầu.
- Chấm điểm ở cấp dự án; theo dõi tổng hợp.

Quản trị:
- Cấu hình kỳ học/batch, định nghĩa các mốc và thời gian.
- Quản lý người dùng, phân quyền; duyệt/điều chỉnh phân công GVHD.
- Theo dõi thống kê, nhật ký hoạt động.

Khách:
- Duyệt thư viện và chi tiết đồ án được công khai.

## Tự động hóa
- Phân công GVHD1 tại mốc “Phân công GVHD”, ưu tiên cân bằng tải.
- Nhắc hạn và khóa tài khoản SV khi quá hạn nộp đề cương; kiểm tra cuối kỳ và khóa nếu thiếu bài nộp bắt buộc.
- Áp dụng middleware “active” để chặn truy cập tài khoản đã khóa.

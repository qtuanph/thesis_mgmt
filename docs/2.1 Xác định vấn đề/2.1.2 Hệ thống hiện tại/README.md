# 2.1.2 Hệ thống hiện tại

Cập nhật: 2025-11-06

Hiện nay, đa phần khoa/bộ môn đã áp dụng một số công cụ số (email, drive, bảng tính) để hỗ trợ quản lý đồ án tốt nghiệp. Tuy nhiên, cách làm này vẫn tồn tại nhiều hạn chế:

### Quy trình thực tế tại khoa (theo mô tả)
• Khoa gửi một đường link nộp đề cương đơn giản. Trang đầu yêu cầu nhập MSSV và một mã 4 chữ số (mặc định "0000" cho lần nộp đầu), giao diện Bootstrap sơ sài.
• Sau khi nhập, hệ thống chuyển sang trang hiển thị thông tin sinh viên và một ô upload file để nộp đề cương.
• Mỗi lần nộp xong, hệ thống cấp một mã 4 chữ số mới để lần sau tra lại/nộp tiếp; người dùng phải tự ghi nhớ mã này.

### Vấn đề phát sinh từ quy trình trên
• Mã 4 chữ số dễ quên → sinh viên mất quyền truy cập hồ sơ nộp, phải liên hệ khoa để hỗ trợ thủ công.
• Cơ chế định danh dựa vào mã ngắn và không có tài khoản đăng nhập làm tăng rủi ro nhầm lẫn/bảo mật.
• Trải nghiệm không nhất quán: giao diện tối giản, thiếu theo dõi trạng thái sau khi nộp, không có nhắc hạn.
• Lịch sử nộp và phản hồi không tập trung, khó truy vết qua nhiều lần nộp.

• Quy trình tìm – nộp – phản hồi còn mang tính thủ công: sinh viên phải tự lần theo danh sách mốc và đường dẫn rời rạc; giảng viên phản hồi qua nhiều kênh khó tổng hợp.
• Theo dõi tiến độ phân tán: trạng thái “đã nộp/chưa nộp/chờ phản hồi” không tập trung, khó truy vết lịch sử.
• Thiếu tự động hóa theo mốc: không có nhắc hạn nhất quán, không khóa truy cập khi quá hạn; phân công GVHD thủ công, khó cân bằng tải.
• Trải nghiệm người dùng không nhất quán giữa lớp/giảng viên; khó sử dụng trên thiết bị di động do bố cục không chuẩn.
• Chấm điểm cục bộ theo mốc, dẫn tới sai lệch so với điểm tổng kết dự án; tốn công kiểm tra đối chiếu.

Hệ quả là tốn thời gian vận hành, dễ phát sinh lỗi dữ liệu, giảm minh bạch và gây áp lực cho cả sinh viên lẫn giảng viên. Vì vậy, cần một nền tảng hợp nhất, tiêu chuẩn hóa quy trình theo mốc, có khả năng tự động nhắc/khóa và phân công hợp lý để nâng cao hiệu quả toàn bộ vòng đời đồ án.
# 2.1.4 Giới hạn của hệ thống

Cập nhật: 2025-11-06

Mặc dù hệ thống được thiết kế nhằm tối ưu hóa trải nghiệm quản lý đồ án, vẫn tồn tại một số giới hạn do phạm vi và yếu tố kỹ thuật:

• Phụ thuộc vào chất lượng dữ liệu đầu vào (mốc, thời hạn, thông tin người dùng): nếu khai báo chưa chuẩn, nhắc/khóa hoặc phân công có thể chưa tối ưu.
• Tự động hóa đặt trọng tâm vào lịch mốc; chưa bao quát các quy trình ngoại lệ phức tạp (đặc thù từng khoa/lớp) nếu không cấu hình bổ sung.
• Chưa tích hợp kiểm tra đạo văn nâng cao; chưa hỗ trợ lập lịch buổi bảo vệ và biên bản điện tử.
• Giới hạn về nền tảng: hiện chủ yếu hỗ trợ web responsive; chưa có ứng dụng di động riêng, chưa tích hợp SSO/LDAP.
• Bảo mật và quyền riêng tư: áp dụng các biện pháp nền tảng của framework, nhưng cần cấu hình vận hành nghiêm ngặt (sao lưu, phân quyền, giám sát) để đạt mức bảo vệ cao hơn.

Các giới hạn trên là cơ sở để lập kế hoạch mở rộng trong giai đoạn tiếp theo:
• Bổ sung kiểm tra đạo văn và kho học liệu.
• Mở rộng module lập lịch bảo vệ, ký số biên bản.
• Hỗ trợ xác thực liên thông (SSO), thông báo đa kênh (email/SMS/Teams/Zalo…), và dashboard phân tích số liệu.
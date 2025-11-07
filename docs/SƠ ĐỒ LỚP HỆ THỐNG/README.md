# Sơ đồ lớp hệ thống

- Tệp sơ đồ: `class-diagram.drawio`
- Cách mở: Vào https://app.diagrams.net (draw.io) → File → Open From → chọn file này. Hoặc cài extension Draw.io trong VS Code và mở trực tiếp.

## Phạm vi và lưu ý
- Bao quát các thực thể chính: User, Role, Project, Submission, Milestone, Batch, Semester, Notification, StudentBatch và các mô-đun Hỗ trợ (Support*)/Đổi GVHD (ChangeRequest)/Công khai đồ án (PublicProject).
- Ký hiệu quan hệ ghi ngay trên đường nối (ví dụ: 1:N, N:1, M:N). Một số quan hệ có nhiều vai trò (ví dụ User với Project: student/supervisor1/supervisor2) được ghi chú bằng nhãn nét đứt.
- Trường được liệt kê ở mức tối thiểu (khóa chính, khóa ngoại, các trường quan trọng) để đảm bảo sơ đồ rõ ràng, dễ đọc.

Nếu cần thêm chi tiết (thuộc tính đầy đủ, ràng buộc), hãy báo để mình xuất thêm phiên bản chi tiết hoặc tách sơ đồ theo nhóm chức năng.

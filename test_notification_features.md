# TEST NOTIFICATION FEATURES - ADMIN

## ✅ Checklist kiểm tra tính năng

### 1. 📝 Tạo Thông báo mới (Create Notification)
**Route:** `GET /admin/notifications/create`

**Test cases:**
- [ ] Form hiển thị đầy đủ các trường
- [ ] Dropdown loại thông báo có đủ 6 options (info, success, warning, error, danger, system)
- [ ] Radio buttons chọn đối tượng nhận (single, role, all)
- [ ] JavaScript toggle hiển thị đúng selection box

**Gửi thông báo đến 1 người:**
- [ ] Chọn "Một người dùng"
- [ ] Chọn user từ dropdown
- [ ] Submit → Notification được tạo
- [ ] Redirect về index với success message

**Gửi thông báo theo vai trò:**
- [ ] Chọn "Theo vai trò"
- [ ] Chọn role (student/lecturer/admin)
- [ ] Submit → Tạo notifications cho tất cả user trong role đó
- [ ] Hiển thị số lượng người nhận

**Gửi toàn bộ hệ thống:**
- [ ] Chọn "Toàn bộ hệ thống"
- [ ] Submit → Tạo notifications cho ALL users
- [ ] Success message hiển thị tổng số người nhận

---

### 2. 📨 Gửi hàng loạt (Bulk Send)
**Route:** `POST /admin/notifications/bulk-send`

**Test cases:**
- [ ] Click nút "Gửi hàng loạt" mở modal
- [ ] Modal có form với các trường: title, message, type
- [ ] 3 checkboxes: Sinh viên, Giảng viên, Quản trị viên
- [ ] Chọn ít nhất 1 checkbox → Submit
- [ ] Thông báo gửi đến đúng nhóm người dùng
- [ ] Không chọn checkbox nào → Hiển thị error message

**Validation:**
- [ ] Title required
- [ ] Message required
- [ ] Type required
- [ ] Ít nhất 1 recipient group required

---

### 3. ✅ Bulk Actions
**Route:** `POST /admin/notifications/bulk-action`

**Test cases:**
- [ ] Checkbox "Select All" chọn tất cả notifications
- [ ] Checkbox individual cho từng notification
- [ ] Buttons "Đánh dấu đã đọc" và "Xóa được chọn" disabled khi chưa chọn

**Mark as Read:**
- [ ] Chọn multiple notifications (unread)
- [ ] Click "Đánh dấu đã đọc"
- [ ] Confirm → Notifications được mark as read
- [ ] Success message hiển thị số lượng

**Delete selected:**
- [ ] Chọn multiple notifications
- [ ] Click "Xóa được chọn"
- [ ] Confirm dialog xuất hiện
- [ ] Confirm → Notifications bị xóa
- [ ] Success message hiển thị số lượng

---

### 4. 🔍 Filters & Search
**Test cases:**

**Filter by status:**
- [ ] Dropdown "Tất cả trạng thái"
- [ ] Chọn "Chưa đọc" → Chỉ hiện unread
- [ ] Chọn "Đã đọc" → Chỉ hiện read

**Filter by type:**
- [ ] Dropdown "Tất cả loại"
- [ ] Chọn type (info/success/warning...) → Lọc đúng

**Filter by user role:**
- [ ] Dropdown "Tất cả vai trò"
- [ ] Chọn "Sinh viên" → Chỉ hiện notifications của students
- [ ] Chọn "Giảng viên" → Chỉ hiện notifications của lecturers
- [ ] Chọn "Quản trị viên" → Chỉ hiện notifications của admins

**Search:**
- [ ] Tìm theo title
- [ ] Tìm theo message
- [ ] Tìm theo username
- [ ] Tìm theo display_name

**Combined filters:**
- [ ] Kết hợp status + type
- [ ] Kết hợp role + search
- [ ] Kết hợp tất cả filters
- [ ] Pagination giữ lại filters

---

### 5. 👁️ View Notification Detail
**Route:** `GET /admin/notifications/{id}`

**Test cases:**
- [ ] Click "Xem" từ list → Navigate đến detail page
- [ ] Hiển thị đầy đủ thông tin:
  - Title
  - Message (with line breaks)
  - Type badge với màu sắc
  - Thông tin người nhận (tên, username, email, role)
  - Metadata (ngày tạo, trạng thái, ID)
- [ ] Auto mark as read khi mở
- [ ] Nút "Quay lại danh sách"
- [ ] Nút "Xóa thông báo" (với confirm)
- [ ] Nút "Gửi thông báo mới" (pre-fill user_id)

---

### 6. 🗑️ Delete Actions

**Delete single:**
- [ ] Click icon trash từ list
- [ ] Confirm dialog
- [ ] Notification bị xóa
- [ ] Success message

**Delete from detail page:**
- [ ] Từ detail page, click "Xóa thông báo"
- [ ] Confirm
- [ ] Xóa và redirect về index

---

### 7. 📊 Statistics
**Test cases:**
- [ ] Card "Tổng thông báo" hiển thị đúng total count
- [ ] Card "Chưa đọc" hiển thị đúng unread count
- [ ] Card "Đã đọc" hiển thị đúng read count
- [ ] Card "Hôm nay" hiển thị notifications created today

---

### 8. 📄 Pagination
**Test cases:**
- [ ] Pagination Bootstrap 5 hiển thị đúng
- [ ] Click next/prev page hoạt động
- [ ] Giữ lại filters khi chuyển trang
- [ ] Hiển thị "Showing X to Y of Z results"

---

## 🧪 Test Scenarios

### Scenario 1: Admin gửi cảnh báo deadline cho tất cả sinh viên
```
1. Login as admin
2. Vào /admin/notifications/create
3. Title: "Nhắc nhở: Deadline nộp báo cáo"
4. Message: "Các bạn sinh viên lưu ý deadline nộp báo cáo cuối kỳ là 30/10/2025"
5. Type: Warning
6. Chọn "Theo vai trò" → Student
7. Submit
8. Verify: Tất cả students nhận được notification
```

### Scenario 2: Gửi hàng loạt đến nhiều nhóm
```
1. Vào /admin/notifications
2. Click "Gửi hàng loạt"
3. Title: "Bảo trì hệ thống"
4. Message: "Hệ thống sẽ bảo trì vào 2h sáng ngày mai"
5. Type: System
6. Check: Sinh viên + Giảng viên + Quản trị viên
7. Submit
8. Verify: ALL users nhận được
```

### Scenario 3: Bulk delete old notifications
```
1. Filter notifications by date range (old ones)
2. Select all
3. Click "Xóa được chọn"
4. Confirm
5. Verify: Xóa thành công
```

---

## 🐛 Known Issues to Check

- [ ] Validation errors hiển thị đúng
- [ ] CSRF token included trong forms
- [ ] Authorization (chỉ admin mới truy cập được)
- [ ] XSS protection trong message display
- [ ] SQL injection protection trong search
- [ ] Race condition khi bulk send với nhiều users
- [ ] Memory limit khi gửi đến 1000+ users

---

## ✨ Code Coverage

**Controller Methods:**
- [x] index() - List with filters
- [x] show() - View detail + auto mark read
- [x] create() - Show form
- [x] store() - Create notification (single/role/all)
- [x] destroy() - Delete single
- [x] bulkSend() - Bulk send to groups
- [x] bulkAction() - Mark read/delete multiple
- [x] destroyAll() - Delete all (if needed)

**Views:**
- [x] index.blade.php - List with filters, stats, bulk actions
- [x] create.blade.php - Create form with dynamic recipient selection
- [x] show.blade.php - Detail view
- Modal for bulk send (inline trong index.blade.php)

**JavaScript:**
- [x] Toggle recipient options
- [x] Select all checkboxes
- [x] Enable/disable bulk action buttons
- [x] Bulk action submission

---

## 🚀 Next Steps

1. Run manual tests cho tất cả test cases trên
2. Fix bugs nếu có
3. Test performance với large dataset
4. Add logging cho admin actions
5. Consider adding email notifications
6. Add export notifications to CSV/Excel

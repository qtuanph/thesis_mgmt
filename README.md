# HỆ THỐNG QUẢN LÝ ĐỒ ÁN TỐT NGHIỆP - PROJECT STATUS UPDATE

**Tên đồ án:** Thiết kế và xây dựng hệ thống quản lý đồ án tốt nghiệp cho khoa công nghệ thông tin  
**Công nghệ:** Laravel MVC  
**Thư mục controller:** `app/Http/Controllers/Web` - Controller chia theo các tác nhân  

> **Cập nhật mới nhất:** 23/09/2025 - Hoàn thành Authentication System và Profile Management

---

## A. CÁC ROLE VÀ CHỨC NĂNG

### 1. Sinh viên (Student) ✅ **HOÀN THÀNH PARTIAL**
- ✅ **Dashboard với timeline đồ án** - Hiển thị lộ trình 5 bước hoàn chỉnh
- ✅ **Profile management** - Xem và cập nhật thông tin cá nhân
- ✅ **Project tracking** - Theo dõi tiến độ với progress bar thực tế
- ✅ **Notification system** - Hệ thống thông báo với FAB button
- ⏳ Đăng ký/nhận dự án (chưa implement)
- ⏳ Gửi yêu cầu hỗ trợ (chưa implement)

### 2. Giảng viên (Lecturer) ✅ **HOÀN THÀNH PARTIAL**  
- ✅ **Dashboard với student management** - Quản lý sinh viên được giám sát
- ✅ **Profile management** - Cập nhật thông tin và khoa/phòng ban
- ✅ **Project supervision tracking** - Thống kê dự án giám sát
- ✅ **Recent notifications display** - Hiển thị thông báo gần đây
- ⏳ Cập nhật tiến độ, feedback (chưa implement)
- ⏳ View student submissions (chưa implement)

### 3. Quản trị viên (Admin) ✅ **HOÀN THÀNH PARTIAL**
- ✅ **Admin dashboard với stats** - Thống kê tổng quan hệ thống  
- ✅ **Super admin profile** - Quản lý thông tin với full privileges
- ✅ **System management tools** - Quick actions và admin controls
- ✅ **User statistics display** - Hiển thị số lượng user theo role
- ⏳ User management (CRUD users) - chưa implement
- ⏳ Project management system - chưa implement
- ⏳ Notification management - chưa implement

---

## B. DATABASE STATUS ✅ **HOÀN THÀNH**

**13 bảng đã tạo thủ công và có đầy đủ dữ liệu test:**

### Core Tables (Đã có data):
- ✅ `users` - 3 users test (student, lecturer, admin)
- ✅ `roles` - 3 roles (student, lecturer, admin)  
- ✅ `user_roles` - Phân quyền cho 3 users
- ✅ `semesters` - Học kỳ hiện tại
- ✅ `batches` - Đợt đồ án 
- ✅ `projects` - Dự án test cho student

### Support Tables:
- ✅ `milestones` - Các mốc thời gian
- ✅ `submissions` - Bài nộp  
- ✅ `notifications` - Thông báo hệ thống
- ✅ `support_requests` - Yêu cầu hỗ trợ
- ✅ `change_requests` - Yêu cầu đổi GVHD
- ✅ `public_projects` - Thư viện công khai
- ✅ `student_batches` - SV đăng ký đợt

---

## C. MODELS & RELATIONSHIPS ✅ **HOÀN THÀNH**

**13 Models đã implement đầy đủ với relationships:**

### User System:
- ✅ `User.php` - Có methods: hasRole(), isStudent(), isLecturer(), isAdmin()
- ✅ `Role.php` - Many-to-many với User
- ✅ `UserRole.php` - Pivot table

### Academic System:  
- ✅ `Semester.php`, `Batch.php`, `StudentBatch.php`
- ✅ `Project.php` - 1 student = 1 project, có supervisor
- ✅ `Milestone.php`, `Submission.php`

### Support System:
- ✅ `Notification.php`, `SupportRequest.php`, `ChangeRequest.php`
- ✅ `PublicProject.php`

**Key Relationships đã implement:**
- User có nhiều Projects (as supervisor)
- User có 1 Project (as student)  
- User có nhiều Notifications
- Project thuộc về Student và Supervisor
- Project có nhiều Submissions theo Milestones

---

## D. AUTHENTICATION & AUTHORIZATION ✅ **HOÀN THÀNH**

### Auth System:
- ✅ **Login/Logout** - Hoàn chỉnh với session management
- ✅ **Role-based routing** - Auto redirect theo role sau login
- ✅ **Password change** - Universal cho tất cả roles
- ✅ **Profile management** - Mỗi role có profile riêng

### Middleware:
- ✅ **RoleMiddleware** - Phân quyền truy cập theo role
- ✅ **Auth middleware** - Bảo vệ routes cần đăng nhập

### Routes Structure:
- ✅ `auth/*` - Authentication routes
- ✅ `student/*` - Student area với middleware role:student
- ✅ `lecturer/*` - Lecturer area với middleware role:lecturer  
- ✅ `admin/*` - Admin area với middleware role:admin
- ✅ `/dashboard` - Universal dashboard redirector

---

## E. CONTROLLERS IMPLEMENTATION STATUS

### ✅ **HOÀN THÀNH:**

#### AuthController.php
- ✅ Login/logout functionality
- ✅ Password change system  
- ✅ Session management
- ✅ Role-based redirecting

#### Student/UserController.php
- ✅ Dashboard với timeline và stats thực tế
- ✅ Profile view/edit với project info
- ✅ Real database integration
- ✅ Progress tracking system

#### Lecturer/UserController.php  
- ✅ Dashboard với supervised projects
- ✅ Profile management với department update
- ✅ Student supervision tracking
- ✅ Notification system

#### Admin/UserController.php
- ✅ Dashboard với system statistics  
- ✅ Super admin profile management
- ✅ User statistics từ database
- ✅ Admin privilege display

### ⏳ **CHƯA IMPLEMENT:**
- User management (CRUD users)
- Project assignment system
- Submission system với file upload
- Notification broadcasting
- Public library auto-migration

---

## F. BUSINESS RULES & SORTING LOGIC ✅ **MỚI THÊM**

### **Batch Management Sorting Rules:**

#### **1. Thứ tự hiển thị Đợt đồ án (3 phần):**
1. **🔵 ĐANG DIỄN RA** (Current Batches)
   - Sắp xếp: Cũ → Mới (theo start_date ASC)
   - Highlight: Background xanh nhạt, badge xanh
   - Priority: Hiển thị đầu tiên

2. **🟡 SẮP TỚI** (Upcoming Batches)  
   - Sắp xếp: Gần → Xa (theo start_date ASC)
   - Logic: Đợt sắp bắt đầu lên trước
   - Badge: Màu vàng warning

3. **⚫ ĐÃ HOÀN THÀNH** (Completed Batches)
   - Sắp xếp: Mới → Cũ (theo end_date DESC)
   - Logic: Đợt vừa kết thúc lên trước
   - Badge: Màu xám secondary

#### **2. Visual Design Rules:**
- **Section Headers:** Màu nền khác nhau cho từng phần
- **Current Batch Highlight:** Background xanh nhạt + text đậm
- **Badge Colors:** Primary (đang diễn ra), Warning (sắp tới), Secondary (hoàn thành)
- **Milestone Button:** Highlighted cho đợt đang diễn ra

#### **3. Database Timeline (Cũ → Mới):**
```
HK1_2025_2026_DOT1 ← Cũ nhất (Sep 2025)
HK1_2025_2026_DOT2 
HK2_2025_2026_DOT1
HK2_2025_2026_DOT2
HK1_2026_2027_DOT1 ← Mới nhất (Aug 2026)
```

#### **4. Controller Logic:**
- **Phân loại:** `isCurrent()`, `isUpcoming()`, `else` (completed)
- **Sắp xếp:** Collection sort theo rules trên
- **Merge order:** Current + Upcoming + Completed
- **Pagination:** Maintain order across pages

### **Academic Year Timeline:**
- **Năm học 2025-2026:** HK1 (Sep-Jan) → HK2 (Feb-Jun)
- **Năm học 2026-2027:** HK1 (Sep-Jan) → HK2 (Feb-Jun)
- **Đợt pattern:** Mỗi học kỳ có 1-3 đợt đồ án

---

## H. CURRENT DEVELOPMENT STATUS

### **Mức độ hoàn thành: ~78%** ⬆️ **(Tăng từ 75%)**

#### ✅ **Completed (78%):**
- **Database & Models:** 100% ✅
- **Authentication System:** 100% ✅  
- **Role-based Authorization:** 100% ✅
- **Core Views & Layouts:** 95% ✅
- **Profile Management:** 100% ✅
- **Dashboard Systems:** 90% ✅
- **Frontend Design:** 95% ✅
- **Batch Management:** 90% ✅ **(Mới hoàn thành sorting logic)**
- **Milestone Management:** 85% ✅

#### ⏳ **In Progress (17%):**
- **Business Logic Controllers:** 35%
- **File Upload System:** 0%
- **Notification Broadcasting:** 0%

#### ❌ **Not Started (5%):**
- **Advanced Admin Features:** 0%
- **Public Library Auto-migration:** 0%
- **Email System:** 0%

### **Latest Updates - 23/09/2025:**
- ✅ **Batch sorting logic hoàn chỉnh** - 3-section display với highlight
- ✅ **Section-based table view** - Visual separation cho trạng thái
- ✅ **Current batch highlighting** - Nhấn mạnh đợt đang diễn ra
# HỆ THỐNG QUẢN LÝ ĐỒ ÁN TỐT NGHIỆP (thesis_mgmt)

Phiên bản README cập nhật - 2025-11-10

Mô tả ngắn
---
Hệ thống quản lý đồ án tốt nghiệp dành cho Khoa/Cơ sở đào tạo, hỗ trợ các vai trò: Sinh viên, Giảng viên, Quản trị viên. Ứng dụng được xây dựng bằng Laravel (PHP) theo kiến trúc MVC, tập trung vào quản lý đợt đồ án (batches), milestone, nộp bài (submissions), yêu cầu hỗ trợ và thư viện đồ án công khai.

Mục tiêu của README này
---
- Tóm tắt cấu trúc dự án và trạng thái hiện tại
- Hướng dẫn chạy project (setup, cấu hình môi trường)
- Tài liệu kỹ thuật ngắn: models, controllers, database, business rules
- Ghi chú thay đổi quan trọng (đã xóa các gọi log trong controller/model/view theo yêu cầu)
- Các bước tiếp theo và cách đóng góp

Nội dung chính
---
1. Công nghệ chính
2. Cài đặt & khởi chạy (local)
3. Cấu hình môi trường
4. Cơ sở dữ liệu (schema & migration notes)
5. Kiến trúc code & điểm cần lưu ý
6. Thay đổi quan trọng (logs)
7. Kiểm thử & kiểm tra nhanh
8. Tiếp theo / To-do / Contributing

1) Công nghệ chính
---
- Backend: Laravel (php framework)
- PHP >= 8.x (dự án dùng PHP 8.4.x trong tài liệu)
- Database: MySQL (hoặc MariaDB)
- Frontend: Blade templates + Bootstrap 5
- Các package chính: được quản lý bằng Composer (xem `composer.json`)

2) Cài đặt & khởi chạy (local)
---
Mô tả ngắn các bước để chạy project trên máy dev (Windows / PowerShell):

1. Clone repository và chuyển vào thư mục:

```powershell
git clone <repo_url> thesis_mgmt
cd thesis_mgmt
```

2. Cài phụ thuộc PHP bằng Composer (nếu chưa có Composer, cài Composer trước):

```powershell
composer install --no-interaction --prefer-dist
```

3. Tạo file môi trường `.env` (sao chép từ `.env.example` nếu có) và cập nhật cấu hình DB, APP_KEY, v.v.:

```powershell
cp .env.example .env
# (sửa .env theo DB và môi trường local của bạn)
php artisan key:generate
```

4. Thiết lập database:
- Nếu bạn có SQL schema sẵn (dự án có `database/updated_schema.sql`), có thể import file đó.
- Hoặc chạy migrations/seeds (nếu migration được cung cấp):

```powershell
php artisan migrate --seed
```

5. Chạy built-in server (hoặc cấu hình vhost):

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

6. Truy cập: http://127.0.0.1:8000

Lưu ý: dự án có thể chứa dữ liệu test đã seed sẵn; xem `database/seeders/DatabaseSeeder.php`.

3) Cấu hình môi trường (chỉ dẫn nhanh)
---
- `.env` quan trọng: DB_CONNECTION, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
- Mail: nếu cần gửi email, cấu hình `MAIL_*` trong `.env` (gợi ý dùng Mailtrap cho dev)
- Storage: dự án sử dụng disk `local` và prefix `private/` cho các file nộp; chạy `php artisan storage:link` nếu cần public disk.

4) Cơ sở dữ liệu (schema & notes)
---
- Dự án mô tả 13 bảng chính: `users`, `roles`, `user_roles`, `semesters`, `batches`, `projects`, `milestones`, `submissions`, `notifications`, `support_requests`, `support_messages`, `change_requests`, `public_projects`.
- Một số file/buider migration có thể nằm trong `database/migrations` và `database/seeders`.
- Nếu bạn có `database/updated_schema.sql`, import trực tiếp vào MySQL để khởi tạo schema và dữ liệu test nhanh.

Thiết kế quan trọng:
- `projects.student_id` là UNIQUE — mỗi sinh viên chỉ 1 dự án
- `submissions` liên kết với `milestones` để phân loại loại nộp (proposal/progress/final)
- `public_projects` lưu metadata và đường dẫn file ZIP khi chuyển sang thư viện công khai

5) Kiến trúc code & điểm cần lưu ý
---
- Controllers chia theo vai trò trong `app/Http/Controllers/Web/{Student, Lecturer, Admin}`.
- Models chính nằm ở `app/Models` (13 models). Các quan hệ Eloquent đã triển khai giữa User, Project, Submission, Milestone, Notification, SupportRequest, ChangeRequest, PublicProject.
- Middleware phân quyền: có `RoleMiddleware` để bảo vệ route theo role.
- Views: Blade templates trong `resources/views`. Layout chung ở `resources/views/layouts`.
- Console commands (scheduling/automation): `app/Console/Commands` chứa một số command như `MilestoneAutomationCommand` và `ProjectsProcessCommand`.

Gợi ý dev:
- Khi chỉnh sửa file upload/IO, luôn kiểm tra `storage` disk được cấu hình và quyền truy cập.
- File submissions được lưu với prefix `private/` trên disk local (ở code có chèn 'private/').

6) Thay đổi quan trọng đã thực hiện (LOGS)
---
Yêu cầu gần đây: loại bỏ các dòng gọi log trực tiếp trong controllers/models/views vì bạn muốn không lưu log ở controller.

Những thay đổi đã áp dụng trong repo ngày 2025-11-10:
- Đã xóa các gọi `Log::info`, `Log::error`, `Log::warning`, `\Log::info` trong:
  - `app/Http/Controllers/...` (các controller trong `Web/Student` và `Web/Admin` và các controller khác tìm thấy)
  - `app/Models/SupportMessage.php`, `app/Models/User.php`, `app/Models/Submission.php`
  - `resources/views/admin/submissions/show.blade.php` (đã xóa debug log trong view)
- Giữ nguyên: notifications, lỗi trả về cho user, try/catch blocks, và các thao tác dữ liệu. Chỉ loại bỏ các dòng ghi log chứ không thay đổi logic nghiệp vụ.

Lý do: giảm clutter logging tại controller/model, tránh log sensitive info trong view; nếu cần audit, đề xuất đưa logging vào observer/middleware hoặc job queue.

7) Kiểm thử & kiểm tra nhanh
---
- Sau khi chỉnh sửa log: đã chạy `php -l` để kiểm tra cú pháp cho các file đã chỉnh sửa — không phát hiện lỗi cú pháp.
- Bạn có thể chạy test suite (nếu có) hoặc 1 vài request manual bằng trình duyệt/postman để kiểm thử feature chính.

Ví dụ chạy nhanh kiểm tra route cơ bản:
```powershell
php artisan route:list
php artisan tinker
>>> \App\Models\User::first()
```

8) Các bước tiếp theo & đóng góp
---
- Muốn tôi tạo commit và mở PR với các thay đổi (logs removal)? Mình có thể tạo commit & PR tự động.
- Gợi ý cải tiến (nếu muốn audit):
  1. Tạo bảng `audit_logs` và một Eloquent model `AuditLog`.
  2. Dùng model observers (`created`, `updated`, `deleted`) để ghi lại event quan trọng.
  3. Hoặc dùng middleware cho HTTP requests để log route-level events và user info.
- Nếu muốn, mình có thể: implement observer + migration cho audit table, hoặc tạo PR chứa commit thay đổi logs.

9) Tài liệu & sơ đồ
---
- File sơ đồ lớp hiện có: `docs/SƠ ĐỒ LỚP HỆ THỐNG/class-diagram.drawio` (draw.io XML) — xem để hiểu ERD/class diagram.
- MILESTONE_LOGIC.md, test_notification_features.md có các thảo luận nội bộ về logic milestone/notification.

10) Liên hệ / hỗ trợ
---
- Nếu cần thay đổi cụ thể (giữ một vài log ở điểm nhất định), cho biết file và dòng/feature mình sẽ restore.
- Muốn mình tạo PR: trả lời "Tạo PR" và mình sẽ commit + push + mở PR vào branch `main` (hoặc tạo branch mới nếu bạn muốn review trước).

11) Ghi chú cuối
---
- README này đã cập nhật trạng thái tính tới 2025-11-10.
- Mình đã tuân theo yêu cầu "xóa log" và chỉ thao tác trên project source code để giữ an toàn (không xóa file dữ liệu, không thay đổi cấu trúc DB ngoài việc xóa các dòng log).

-- Hết --


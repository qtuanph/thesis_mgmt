-- ===============================
-- DATABASE INIT - UPDATED VERSION WITH TIMESTAMPS
-- ===============================
CREATE DATABASE IF NOT EXISTS thesis_mgmt 
  CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;
USE thesis_mgmt;

-- ===============================
-- 1. NGƯỜI DÙNG & PHÂN QUYỀN
-- ===============================
CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,   -- student, lecturer, admin
  description VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(255) NOT NULL UNIQUE,
  display_name VARCHAR(255),
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  department VARCHAR(100),              -- Lưu "Lớp - Ngành" cho sinh viên
  email_verified_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE user_roles (
  user_id INT NOT NULL,
  role_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, role_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
);

-- ===============================
-- 2. HỌC KỲ & ĐỢT ĐỒ ÁN
-- ===============================
CREATE TABLE semesters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,     -- e.g. HK1_2025_2026
  name VARCHAR(255) NOT NULL,           -- "Học kỳ 1 - Năm học 2025-2026"
  semester ENUM('HK1','HK2','HK3') NOT NULL,
  academic_year VARCHAR(20) NOT NULL,   -- "2025-2026"
  start_date DATE,
  end_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE batches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  semester_id INT NOT NULL,
  code VARCHAR(50) NOT NULL UNIQUE,     -- e.g. HK1_2025_2026_DOT1
  name VARCHAR(255) NOT NULL,           -- "Đợt 1 HK1 năm học 2025-2026"
  start_date DATE,
  end_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE CASCADE
);

-- Sinh viên chọn đợt (nếu nhiều đợt)
CREATE TABLE student_batches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  batch_id INT NOT NULL,
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE(student_id, batch_id),
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE
);

-- ===============================
-- 3. MỐC TIẾN TRÌNH
-- ===============================
CREATE TABLE milestones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  batch_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,          -- e.g. "Nộp đề cương"
  description TEXT,
  start_date DATE,
  end_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE
);

-- ===============================
-- 4. ĐỒ ÁN (MỖI SINH VIÊN = 1 ĐỒ ÁN) - CẬP NHẬT 2 GVHD
-- ===============================
CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  batch_id INT NOT NULL,
  student_id INT NOT NULL UNIQUE,      -- mỗi SV chỉ có 1 đồ án
  supervisor_id1 INT,                  -- GVHD chính (bắt buộc)
  supervisor_id2 INT,                  -- GVHD phụ (tùy chọn)
  code VARCHAR(50) NOT NULL UNIQUE,    -- e.g. KTLT-2025-001
  title VARCHAR(500) NOT NULL,
  description TEXT,                    -- mô tả chi tiết đồ án
  status ENUM('draft','in_progress','submitted','graded','archived') DEFAULT 'draft',
  final_grade DECIMAL(4,2) DEFAULT NULL,   -- điểm do hội đồng chấm
  graded_at TIMESTAMP NULL,                -- ngày chấm điểm
  is_public BOOLEAN NOT NULL DEFAULT FALSE, -- cho phép public sau khi hoàn thành
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (supervisor_id1) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (supervisor_id2) REFERENCES users(id) ON DELETE SET NULL
);

-- ===============================
-- 5. BÀI NỘP THEO MỐC (KÈM FEEDBACK)
-- ===============================
CREATE TABLE submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  milestone_id INT NOT NULL,
  file_path VARCHAR(500) NOT NULL,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  feedback TEXT,                           -- feedback mới nhất
  feedback_by INT,                         -- ai feedback (supervisor/admin)
  feedback_at TIMESTAMP NULL,              -- thời gian feedback
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE(project_id, milestone_id),        -- mỗi project chỉ 1 submission/milestone
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  FOREIGN KEY (milestone_id) REFERENCES milestones(id) ON DELETE CASCADE,
  FOREIGN KEY (feedback_by) REFERENCES users(id) ON DELETE SET NULL
);

-- ===============================
-- 6. YÊU CẦU ĐỔI GIẢNG VIÊN - CẬP NHẬT
-- ===============================
CREATE TABLE change_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  project_id INT NOT NULL,             -- THÊM: liên kết trực tiếp với project
  supervisor_type ENUM('supervisor1', 'supervisor2') NOT NULL, -- THÊM: đổi GVHD nào
  old_supervisor_id INT,               -- GVHD cũ (có thể NULL nếu chưa có)
  new_supervisor_id INT NOT NULL,      -- GVHD mới đề xuất
  reason TEXT NOT NULL,                -- lý do đổi
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  admin_response TEXT,                 -- phản hồi từ admin
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  FOREIGN KEY (old_supervisor_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (new_supervisor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ===============================
-- 7. THÔNG BÁO
-- ===============================
CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,         -- THÊM: tiêu đề thông báo
  message TEXT NOT NULL,               -- nội dung thông báo
  type ENUM('info','warning','success','danger') DEFAULT 'info', -- THÊM: loại thông báo
  related_id INT,                      -- THÊM: ID liên quan (project_id, submission_id, ...)
  related_type VARCHAR(50),            -- THÊM: loại đối tượng liên quan
  is_read BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ===============================
-- 8. THƯ VIỆN ĐỒ ÁN CÔNG KHAI
-- ===============================
CREATE TABLE public_projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL UNIQUE,
  title VARCHAR(500),
  description TEXT,                    -- mô tả công khai
  student_name VARCHAR(255),           -- tên sinh viên
  supervisor1_name VARCHAR(255),       -- tên GVHD 1
  supervisor2_name VARCHAR(255),       -- tên GVHD 2 (có thể NULL)
  department VARCHAR(100),             -- lớp - ngành
  year INT,                           -- năm thực hiện
  final_grade DECIMAL(4,2),           -- điểm cuối
  file_path VARCHAR(500),             -- đường dẫn file đồ án public
  views_count INT DEFAULT 0,          -- THÊM: số lượt xem
  downloads_count INT DEFAULT 0,      -- THÊM: số lượt tải
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- ===============================
-- 9. YÊU CẦU HỖ TRỢ (SUPPORT TICKETS)
-- ===============================
CREATE TABLE support_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,             -- sinh viên gửi yêu cầu
  project_id INT,                      -- dự án liên quan (có thể NULL)
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  priority ENUM('low','medium','high','urgent') DEFAULT 'medium', -- THÊM: độ ưu tiên
  category VARCHAR(50),                -- THÊM: loại yêu cầu
  status ENUM('pending','in_progress','resolved','closed') DEFAULT 'pending',
  assigned_to INT,                     -- THÊM: được phân công cho ai
  admin_response TEXT,                 -- phản hồi từ admin/support
  resolved_at TIMESTAMP NULL,          -- THÊM: thời gian giải quyết
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL,
  FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- ===============================
-- 10. SAMPLE DATA INSERT
-- ===============================

-- Insert roles
INSERT INTO roles (name, description) VALUES 
('admin', 'Quản trị viên hệ thống'),
('lecturer', 'Giảng viên hướng dẫn'),
('student', 'Sinh viên');

-- Insert sample users
INSERT INTO users (username, email, display_name, password, phone, department) VALUES 
('admin', 'admin@cse.edu.vn', 'Quản trị viên', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0123456789', 'Khoa Công nghệ thông tin'),
('lecturer1', 'lecturer1@cse.edu.vn', 'TS. Nguyễn Văn A', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654321', 'Khoa Công nghệ thông tin'),
('lecturer2', 'lecturer2@cse.edu.vn', 'ThS. Trần Thị B', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654322', 'Khoa Công nghệ thông tin'),
('2151060252', 'student1@student.edu.vn', 'Phạm Quốc Tuấn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0123456790', 'CNTT01 - Công nghệ thông tin'),
('2151060253', 'student2@student.edu.vn', 'Nguyễn Thị C', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0123456791', 'CNTT02 - Công nghệ thông tin');

-- Insert user roles
INSERT INTO user_roles (user_id, role_id) VALUES 
(1, 1), -- admin
(2, 2), -- lecturer1
(3, 2), -- lecturer2
(4, 3), -- student1
(5, 3); -- student2

-- Insert semester
INSERT INTO semesters (code, name, semester, academic_year, start_date, end_date) VALUES 
('HK1_2025_2026', 'Học kỳ 1 - Năm học 2025-2026', 'HK1', '2025-2026', '2025-09-01', '2026-01-31');

-- Insert batch
INSERT INTO batches (semester_id, code, name, start_date, end_date) VALUES 
(1, 'HK1_2025_2026_DOT1', 'Đợt 1 HK1 năm học 2025-2026', '2025-09-05', '2025-12-24');

-- Insert student to batch
INSERT INTO student_batches (student_id, batch_id) VALUES 
(4, 1), -- student1 vào đợt 1
(5, 1); -- student2 vào đợt 1

-- Insert standard milestones for batch 1 (6 milestones)
INSERT INTO milestones (batch_id, name, description, start_date, end_date) VALUES 
(1, 'Chọn đợt làm đồ án', 'Thời gian sinh viên đăng ký chọn đợt đồ án phù hợp', '2025-09-05', '2025-09-15'),
(1, 'Phân công Giảng viên hướng dẫn', 'Thời gian phân công GVHD cho sinh viên', '2025-09-16', '2025-10-05'),
(1, 'Nộp đề cương', 'Thời gian sinh viên nộp đề cương đồ án', '2025-10-06', '2025-10-31'),
(1, 'Nộp báo cáo tiến độ', 'Thời gian sinh viên nộp báo cáo tiến độ giữa kỳ', '2025-11-01', '2025-11-25'),
(1, 'Nộp đồ án cuối cùng', 'Thời gian sinh viên hoàn thành và nộp đồ án', '2025-11-26', '2025-12-15'),
(1, 'Cập nhật điểm từ hội đồng', 'Thời gian hội đồng chấm và cập nhật điểm', '2025-12-16', '2025-12-24');

-- Insert sample projects với dual supervision
INSERT INTO projects (batch_id, student_id, supervisor_id1, supervisor_id2, code, title, description, status) VALUES 
(1, 4, 2, 3, 'KTLT-2025-001', 'Hệ thống quản lý đồ án tốt nghiệp', 'Xây dựng hệ thống web quản lý đồ án tốt nghiệp cho khoa CNTT', 'in_progress'),
(1, 5, 2, NULL, 'KTLT-2025-002', 'Ứng dụng mobile quản lý học tập', 'Phát triển ứng dụng mobile hỗ trợ học tập sinh viên', 'in_progress');

-- Insert sample notifications
INSERT INTO notifications (user_id, title, message, type, related_id, related_type) VALUES 
(4, 'Chào mừng!', 'Chào mừng bạn đến với hệ thống quản lý đồ án tốt nghiệp', 'info', NULL, NULL),
(4, 'Đã phân công GVHD', 'Bạn đã được phân công GVHD: TS. Nguyễn Văn A và ThS. Trần Thị B', 'success', 1, 'project'),
(5, 'Chào mừng!', 'Chào mừng bạn đến với hệ thống quản lý đồ án tốt nghiệp', 'info', NULL, NULL),
(5, 'Đã phân công GVHD', 'Bạn đã được phân công GVHD: TS. Nguyễn Văn A', 'success', 2, 'project');

-- ===============================
-- INDEXES FOR PERFORMANCE
-- ===============================
CREATE INDEX idx_projects_student ON projects(student_id);
CREATE INDEX idx_projects_supervisor1 ON projects(supervisor_id1);
CREATE INDEX idx_projects_supervisor2 ON projects(supervisor_id2);
CREATE INDEX idx_submissions_project ON submissions(project_id);
CREATE INDEX idx_submissions_milestone ON submissions(milestone_id);
CREATE INDEX idx_notifications_user ON notifications(user_id, is_read);
CREATE INDEX idx_milestones_batch ON milestones(batch_id);
CREATE INDEX idx_support_requests_student ON support_requests(student_id);
CREATE INDEX idx_change_requests_student ON change_requests(student_id);
CREATE INDEX idx_public_projects_year ON public_projects(year, final_grade);

-- Add indexes for created_at and updated_at for performance
CREATE INDEX idx_users_created_at ON users(created_at);
CREATE INDEX idx_projects_created_at ON projects(created_at);
CREATE INDEX idx_submissions_created_at ON submissions(created_at);
CREATE INDEX idx_notifications_created_at ON notifications(created_at);

-- ===============================
-- VIEWS FOR COMMON QUERIES
-- ===============================

-- View: Project with supervisors info
CREATE VIEW projects_with_supervisors AS
SELECT 
    p.*,
    s.username as student_username,
    s.display_name as student_name,
    s.department as student_department,
    sv1.username as supervisor1_username,
    sv1.display_name as supervisor1_name,
    sv2.username as supervisor2_username,
    sv2.display_name as supervisor2_name,
    b.code as batch_code,
    b.name as batch_name
FROM projects p
LEFT JOIN users s ON p.student_id = s.id
LEFT JOIN users sv1 ON p.supervisor_id1 = sv1.id
LEFT JOIN users sv2 ON p.supervisor_id2 = sv2.id
LEFT JOIN batches b ON p.batch_id = b.id;

-- View: Current milestones
CREATE VIEW current_milestones AS
SELECT 
    m.*,
    b.code as batch_code,
    CASE 
        WHEN CURDATE() < m.start_date THEN 'upcoming'
        WHEN CURDATE() BETWEEN m.start_date AND m.end_date THEN 'current'
        ELSE 'completed'
    END as status
FROM milestones m
LEFT JOIN batches b ON m.batch_id = b.id;

-- ===============================
-- COMMENTS
-- ===============================

/*
MAJOR UPDATES IN THIS VERSION:
1. **FULL TIMESTAMPS**: All tables now have created_at and updated_at columns
2. **STANDARDIZED FORMAT**: 
   - created_at: TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   - updated_at: TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
3. **DUAL SUPERVISION**: Projects support supervisor_id1 (main) + supervisor_id2 (optional)
4. **6 MILESTONES**: Updated to include "Chọn đợt làm đồ án" as first milestone
5. **ENHANCED FEATURES**: All advanced features from previous schema
6. **PERFORMANCE INDEXES**: Added indexes for timestamp columns

TIMESTAMP BEHAVIOR:
- created_at: Automatically set when record is created
- updated_at: Automatically updated when record is modified
- Both are TIMESTAMP type with proper timezone handling
- updated_at can be NULL initially, gets value when first updated

SPECIAL CASES:
- student_batches: Has both registered_at AND standard timestamps
- submissions: Has both submitted_at AND standard timestamps  
- public_projects: Has both added_at AND standard timestamps
- user_roles: Pivot table also gets timestamps for audit trail

COMPATIBILITY:
- All Laravel models will now work with $timestamps = true (default)
- No need to disable timestamps in any model
- Automatic timestamp management by Laravel ORM
- Better audit trail and data tracking

PASSWORD: All sample users use "password123" (hashed with Laravel's Hash::make())
*/

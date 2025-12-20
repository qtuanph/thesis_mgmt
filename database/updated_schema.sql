-- ===============================
-- DATABASE INIT - CLEAN VERSION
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
  name VARCHAR(50) NOT NULL UNIQUE,            -- student, lecturer, admin
  description VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(255) NOT NULL UNIQUE,
  display_name VARCHAR(255),
  dob DATE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  major VARCHAR(100),                          -- Ngành (cho cả SV và GV)
  class VARCHAR(50),                           -- Lớp quản lý (chỉ cho SV)
  active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_active (active),
  INDEX idx_users_major (major),
  INDEX idx_users_class (class)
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
  code VARCHAR(50) NOT NULL UNIQUE,            -- e.g. HK1_2025_2026
  name VARCHAR(255) NOT NULL,                  -- "Học kỳ 1 - Năm học 2025-2026"
  semester ENUM('HK1','HK2','HK3') NOT NULL,
  academic_year VARCHAR(20) NOT NULL,          -- "2025-2026"
  start_date DATE,
  end_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE batches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  semester_id INT NOT NULL,
  code VARCHAR(50) NOT NULL UNIQUE,            -- e.g. HK1_2025_2026_DOT1
  name VARCHAR(255) NOT NULL,                  -- "Đợt 1 HK1 năm học 2025-2026"
  start_date DATE,
  end_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE CASCADE
);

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
  name VARCHAR(100) NOT NULL,                  -- e.g. "Nộp đề cương"
  description TEXT,
  start_date DATE,
  end_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE
);

CREATE TABLE aspirations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  batch_id INT NOT NULL,
  lecturer_id_1 INT,
  lecturer_id_2 INT,
  note VARCHAR(255),
  status VARCHAR(20) DEFAULT 'pending',        -- pending, approved, rejected
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE(user_id, batch_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
  FOREIGN KEY (lecturer_id_1) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (lecturer_id_2) REFERENCES users(id) ON DELETE SET NULL
);

-- ===============================
-- 4. ĐỒ ÁN (MỖI SINH VIÊN = 1 ĐỒ ÁN)
-- ===============================
CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  batch_id INT NOT NULL,
  student_id INT NOT NULL UNIQUE,              -- mỗi SV chỉ có 1 đồ án
  supervisor_id1 INT,                          -- GVHD chính (bắt buộc)
  supervisor_id2 INT,                          -- GVHD phụ (tùy chọn)
  code VARCHAR(50) NOT NULL UNIQUE,            -- e.g. KTLT-2025-001
  title VARCHAR(500) NOT NULL,
  description TEXT,                            -- mô tả chi tiết đồ án
  status ENUM('draft','in_progress','submitted','graded','archived') DEFAULT 'draft',
  final_grade DECIMAL(4,2) DEFAULT NULL,       -- điểm do hội đồng chấm
  graded_at TIMESTAMP NULL,                    -- ngày chấm điểm
  is_public BOOLEAN NOT NULL DEFAULT FALSE,    -- cho phép public sau khi hoàn thành
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (supervisor_id1) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (supervisor_id2) REFERENCES users(id) ON DELETE SET NULL
);

-- ===============================
-- 5. BÀI NỘP THEO MỐC
-- ===============================
CREATE TABLE submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  milestone_id INT NOT NULL,
  file_path VARCHAR(500) NOT NULL,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  feedback TEXT,                               -- feedback mới nhất
  feedback_by INT,                             -- ai feedback (supervisor/admin)
  feedback_at TIMESTAMP NULL,                  -- thời gian feedback
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE(project_id, milestone_id),            -- mỗi project chỉ 1 submission/milestone
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  FOREIGN KEY (milestone_id) REFERENCES milestones(id) ON DELETE CASCADE,
  FOREIGN KEY (feedback_by) REFERENCES users(id) ON DELETE SET NULL
);

-- ===============================
-- 6. YÊU CẦU ĐỔI GIẢNG VIÊN
-- ===============================
CREATE TABLE change_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  project_id INT NOT NULL,
  supervisor_type ENUM('supervisor1','supervisor2') NOT NULL,
  old_supervisor_id INT,
  new_supervisor_id INT NOT NULL,
  reason TEXT NOT NULL,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  admin_response TEXT,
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
  title VARCHAR(255) NOT NULL,                 -- tiêu đề thông báo
  message TEXT NOT NULL,                       -- nội dung thông báo
  type ENUM('info', 'success', 'warning', 'error', 'danger', 'system') DEFAULT 'info',
  related_id INT,
  related_type VARCHAR(50),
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
  description TEXT,                            -- mô tả công khai
  student_name VARCHAR(255),
  supervisor1_name VARCHAR(255),
  supervisor2_name VARCHAR(255),
  major VARCHAR(100),
  student_class VARCHAR(50),
  year varchar(50),
  final_grade DECIMAL(4,2),
  file_path VARCHAR(500),
  views_count INT DEFAULT 0,
  downloads_count INT DEFAULT 0,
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
  student_id INT NOT NULL,
  project_id INT,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  priority ENUM('low','medium','high','urgent') DEFAULT 'medium',
  category ENUM('technical','academic','project','administrative','other') DEFAULT 'other',
  status ENUM('pending','assigned','in_progress','resolved','closed') DEFAULT 'pending',
  assigned_to INT,
  assigned_by INT,
  target_type ENUM('lecturer','admin','system') DEFAULT 'admin',
  target_id INT,
  resolved_at TIMESTAMP NULL,
  resolved_by INT,
  resolution_summary TEXT,
  is_urgent BOOLEAN DEFAULT FALSE,
  is_public BOOLEAN DEFAULT FALSE,
  last_activity_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL,
  FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (target_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (resolved_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE support_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  support_request_id INT NOT NULL,
  sender_id INT NOT NULL,
  sender_type ENUM('student','lecturer','admin') NOT NULL,
  message TEXT NOT NULL,
  is_internal BOOLEAN DEFAULT FALSE,
  is_solution BOOLEAN DEFAULT FALSE,
  attachment_path VARCHAR(500),
  attachment_name VARCHAR(255),
  attachment_size INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (support_request_id) REFERENCES support_requests(id) ON DELETE CASCADE,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE support_assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  support_request_id INT NOT NULL,
  assigned_from INT,
  assigned_to INT,
  assignment_reason TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (support_request_id) REFERENCES support_requests(id) ON DELETE CASCADE,
  FOREIGN KEY (assigned_from) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- ===============================
-- 10. YÊU CẦU LỰA CHỌN GIẢNG VIÊN
-- ===============================
CREATE TABLE supervisor_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  project_id INT NOT NULL,
  supervisor_id INT NOT NULL,
  supervisor_type ENUM('supervisor1','supervisor2') NOT NULL DEFAULT 'supervisor1',
  message TEXT,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  lecturer_response TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  responded_at TIMESTAMP NULL,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ===============================
-- 11. GIẢNG VIÊN THUỘC ĐỢT (LECTURER BATCHES)
-- ===============================
CREATE TABLE lecturer_batches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  batch_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE(batch_id, user_id),
  FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

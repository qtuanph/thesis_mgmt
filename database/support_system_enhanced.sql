-- YÊU CẦU HỖ TRỢ VỚI THREADING SYSTEM
CREATE TABLE support_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  project_id INT,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  priority ENUM('low','medium','high','urgent') DEFAULT 'medium',
  category ENUM('technical','academic','project','administrative','other') DEFAULT 'other',
  status ENUM('pending','assigned','in_progress','resolved','closed') DEFAULT 'pending',
  
  -- THREADING SUPPORT
  assigned_to INT,                     -- Ai được phân công xử lý
  assigned_by INT,                     -- Ai đã phân công
  target_type ENUM('lecturer','admin','system') DEFAULT 'admin', -- Gửi cho ai
  target_id INT,                       -- ID cụ thể nếu gửi cho lecturer
  
  -- RESOLUTION TRACKING
  resolved_at TIMESTAMP NULL,
  resolved_by INT,                     -- Ai đã resolve
  resolution_summary TEXT,             -- Tóm tắt cách giải quyết
  
  -- METADATA
  is_urgent BOOLEAN DEFAULT FALSE,     -- Đánh dấu khẩn cấp
  is_public BOOLEAN DEFAULT FALSE,     -- Có thể xem public không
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

-- THREADING MESSAGES/REPLIES
CREATE TABLE support_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  support_request_id INT NOT NULL,
  sender_id INT NOT NULL,              -- Ai gửi message
  sender_type ENUM('student','lecturer','admin') NOT NULL,
  message TEXT NOT NULL,
  
  -- MESSAGE METADATA
  is_internal BOOLEAN DEFAULT FALSE,   -- Ghi chú nội bộ (chỉ staff thấy)
  is_solution BOOLEAN DEFAULT FALSE,   -- Đánh dấu là solution
  
  -- FILE ATTACHMENTS
  attachment_path VARCHAR(500),
  attachment_name VARCHAR(255),
  attachment_size INT,
  
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  FOREIGN KEY (support_request_id) REFERENCES support_requests(id) ON DELETE CASCADE,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
);

-- TRACKING ASSIGNMENT HISTORY
CREATE TABLE support_assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  support_request_id INT NOT NULL,
  assigned_from INT,                   -- Ai assign
  assigned_to INT,                     -- Assign cho ai
  assignment_reason TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  FOREIGN KEY (support_request_id) REFERENCES support_requests(id) ON DELETE CASCADE,
  FOREIGN KEY (assigned_from) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

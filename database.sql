SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS ngaplut CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ngaplut;

CREATE TABLE IF NOT EXISTS reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lat DECIMAL(9,6) NOT NULL,
  lng DECIMAL(9,6) NOT NULL,
  level TINYINT NOT NULL COMMENT '1 nhe, 2 vua, 3 nang',
  description VARCHAR(255) NOT NULL DEFAULT '',
  photo VARCHAR(64) DEFAULT NULL,
  confirms INT NOT NULL DEFAULT 0,
  clears INT NOT NULL DEFAULT 0,
  status ENUM('active','resolved','hidden') NOT NULL DEFAULT 'active',
  is_sample TINYINT(1) NOT NULL DEFAULT 0,
  client_hash CHAR(64) NOT NULL,
  created_at DATETIME NOT NULL,
  expires_at DATETIME NOT NULL,
  INDEX idx_active (status, expires_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS votes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  report_id INT NOT NULL,
  client_hash CHAR(64) NOT NULL,
  type ENUM('confirm','clear') NOT NULL,
  UNIQUE KEY one_vote (report_id, client_hash),
  FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Tai khoan mac dinh: admin / admin123 (hay doi sau khi dang nhap)
INSERT IGNORE INTO admins (username, password_hash) VALUES ('admin', '$2y$10$bVYNbgK9FaIVaVQ4dRzngO3H6miS9k7wKRnfPavOQcfQrApcBvgL6');

-- Du lieu mau de demo (vi tri gan dung, KHONG phai tinh trang ngap that)
INSERT INTO reports (lat, lng, level, description, is_sample, client_hash, created_at, expires_at)
SELECT * FROM (
  SELECT 21.025300 a, 105.843600 b, 3 c, '[Dữ liệu mẫu] Phố Phan Bội Châu - Lý Thường Kiệt' d, 1 e, 'sample' f, NOW() g, DATE_ADD(NOW(), INTERVAL 6 HOUR) h
  UNION ALL SELECT 21.026900, 105.837900, 2, '[Dữ liệu mẫu] Phố Nguyễn Khuyến', 1, 'sample', NOW(), DATE_ADD(NOW(), INTERVAL 6 HOUR)
  UNION ALL SELECT 21.011800, 105.820700, 2, '[Dữ liệu mẫu] Ngã tư Thái Hà - Chùa Bộc', 1, 'sample', NOW(), DATE_ADD(NOW(), INTERVAL 6 HOUR)
  UNION ALL SELECT 21.020800, 105.789500, 3, '[Dữ liệu mẫu] Đường Dương Đình Nghệ', 1, 'sample', NOW(), DATE_ADD(NOW(), INTERVAL 6 HOUR)
  UNION ALL SELECT 21.036000, 105.799000, 1, '[Dữ liệu mẫu] Phố Hoa Bằng', 1, 'sample', NOW(), DATE_ADD(NOW(), INTERVAL 6 HOUR)
) s
WHERE NOT EXISTS (SELECT 1 FROM reports WHERE is_sample = 1);

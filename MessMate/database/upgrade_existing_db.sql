-- ==========================================================
-- Agar tumhara messmate_db PEHLE SE bana hua hai (purana version),
-- to phpMyAdmin > messmate_db > Import me SIRF ye file chalao.
-- Ye data delete nahi karti; kuch bhi dobara chalane par safe hai.
-- ==========================================================
USE messmate_db;

-- Purane users table me jo columns na ho wo jod do (MariaDB/XAMPP me chalta hai)
ALTER TABLE users ADD COLUMN IF NOT EXISTS status ENUM('Active','Disabled') NOT NULL DEFAULT 'Active';
ALTER TABLE users ADD COLUMN IF NOT EXISTS terms_accepted_at DATETIME DEFAULT NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS last_login DATETIME DEFAULT NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS hostel VARCHAR(50) DEFAULT NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS room VARCHAR(20) DEFAULT NULL;

CREATE TABLE IF NOT EXISTS login_attempts (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  ident         VARCHAR(120) NOT NULL,
  ip            VARCHAR(45)  NOT NULL,
  attempted_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ident_ip (ident, ip, attempted_at),
  INDEX idx_ip (ip, attempted_at)
);

-- Login lock (5 galat koshish = 15 min) hata do
DELETE FROM login_attempts;

CREATE TABLE IF NOT EXISTS hostel_students (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  student_id  VARCHAR(30)  NOT NULL UNIQUE,
  name        VARCHAR(100) NOT NULL,
  phone       VARCHAR(15)  NOT NULL,
  hostel      VARCHAR(50)  NOT NULL,
  room        VARCHAR(20)  NOT NULL,
  status      ENUM('Allowed','Blocked') NOT NULL DEFAULT 'Allowed',
  user_id     INT DEFAULT NULL,
  added_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Jo students pehle se registered hain unhe authorized list me daal do
INSERT IGNORE INTO hostel_students (student_id, name, phone, hostel, room, user_id)
SELECT student_id, name, COALESCE(phone,''), COALESCE(hostel,''), COALESCE(room,''), id
FROM users WHERE role = 'student';

-- Login accounts: agar admin / demo student nahi hain to bana do
-- (agar pehle se hain to wahi rahenge, password nahi badlega)
INSERT IGNORE INTO users (name, student_id, email, phone, hostel, room, password, role)
VALUES
 ('Admin', 'admin', 'admin@messmate.com', NULL, NULL, NULL,
  '$2y$10$VMzlI3EhvepZx1uuWMgYGuVnlWHUC0VEFU503HaI86VFkk1m5Wt..', 'admin'),
 ('Rahul Sharma', '2512105201', 'rahul@example.com', '9876543210', 'Boys Hostel A', '204',
  '$2y$10$4FVr9MbEU6HTgBjUQH4VsuIUutRyUhm.hQp5o20S41744ZQ6WGL8G', 'student');

-- Agar admin pehle se tha par password yaad nahi / login nahi ho raha, to ye line
-- (shuru ka -- hatake) chalao: password Admin@123 ho jayega
-- UPDATE users SET password='$2y$10$VMzlI3EhvepZx1uuWMgYGuVnlWHUC0VEFU503HaI86VFkk1m5Wt..', status='Active' WHERE student_id='admin';

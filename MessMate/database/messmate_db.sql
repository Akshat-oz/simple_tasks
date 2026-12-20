-- MessMate database
-- phpMyAdmin > Import me ye poori file import kar do.

CREATE DATABASE IF NOT EXISTS messmate_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE messmate_db;

-- 1. USERS (students + admin)
CREATE TABLE IF NOT EXISTS users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  student_id    VARCHAR(30)  NOT NULL UNIQUE,   -- admin ke liye bhi login ID (jaise "admin")
  email         VARCHAR(120) NOT NULL UNIQUE,
  phone         VARCHAR(15)  DEFAULT NULL,
  hostel        VARCHAR(50)  DEFAULT NULL,
  room          VARCHAR(20)  DEFAULT NULL,
  password      VARCHAR(255) NOT NULL,          -- password_hash() ka result
  role          ENUM('student','admin') NOT NULL DEFAULT 'student',
  status        ENUM('Active','Disabled') NOT NULL DEFAULT 'Active',
  terms_accepted_at DATETIME DEFAULT NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  last_login    DATETIME DEFAULT NULL
);

-- 2. MENU
CREATE TABLE IF NOT EXISTS menu (
  menu_id       INT AUTO_INCREMENT PRIMARY KEY,
  menu_date     DATE NOT NULL,
  meal_type     ENUM('Breakfast','Lunch','Dinner') NOT NULL,
  food_items    TEXT NOT NULL,
  start_time    TIME NOT NULL,
  end_time      TIME NOT NULL,
  availability  ENUM('Available','Unavailable') NOT NULL DEFAULT 'Available',
  UNIQUE KEY uq_day_meal (menu_date, meal_type)  -- ek din me ek meal ka ek hi menu
);

-- 3. FEEDBACK
CREATE TABLE IF NOT EXISTS feedback (
  feedback_id   INT AUTO_INCREMENT PRIMARY KEY,
  student_id    INT NOT NULL,
  meal_type     ENUM('Breakfast','Lunch','Dinner') NOT NULL,
  feedback_date DATE NOT NULL,
  taste         TINYINT NOT NULL,
  quality       TINYINT NOT NULL,
  hygiene       TINYINT NOT NULL,
  quantity      TINYINT NOT NULL,
  rating        TINYINT NOT NULL,               -- overall
  comment       TEXT,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. COMPLAINTS
CREATE TABLE IF NOT EXISTS complaints (
  complaint_id       INT AUTO_INCREMENT PRIMARY KEY,
  student_id         INT NOT NULL,
  complaint_category VARCHAR(50) NOT NULL,
  meal_type          VARCHAR(20) NOT NULL,
  complaint_date     DATE NOT NULL,
  description        TEXT NOT NULL,
  complaint_image    VARCHAR(255) DEFAULT NULL,
  status             ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
  admin_response     TEXT DEFAULT NULL,
  created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. INVENTORY (stock status yahan save NAHI hota, quantity/expiry se nikalta hai)
CREATE TABLE IF NOT EXISTS inventory (
  item_id       INT AUTO_INCREMENT PRIMARY KEY,
  item_name     VARCHAR(100) NOT NULL,
  category      VARCHAR(50)  NOT NULL,
  quantity      DECIMAL(10,2) NOT NULL DEFAULT 0,
  unit          VARCHAR(20)  NOT NULL,
  supplier      VARCHAR(100) DEFAULT NULL,
  purchase_date DATE DEFAULT NULL,
  expiry_date   DATE DEFAULT NULL,
  min_stock     DECIMAL(10,2) NOT NULL DEFAULT 0
);

-- 6. CONTACT MESSAGES
CREATE TABLE IF NOT EXISTS contact_messages (
  message_id    INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(120) NOT NULL,
  phone         VARCHAR(15)  DEFAULT NULL,
  subject       VARCHAR(100) DEFAULT NULL,
  message       TEXT NOT NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. LOGIN ATTEMPTS (galat password ki koshishen gino, brute-force se bachav)
-- (login_process.php ye table apne aap bhi bana deta hai)
CREATE TABLE IF NOT EXISTS login_attempts (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  ident         VARCHAR(120) NOT NULL,
  ip            VARCHAR(45)  NOT NULL,
  attempted_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ident_ip (ident, ip, attempted_at),
  INDEX idx_ip (ip, attempted_at)
);

-- 8. HOSTEL STUDENTS (AUTHORIZED LIST)
-- Sirf is list me jo Student ID hai wahi register kar sakta hai.
-- Admin panel > "Authorized List" se add / CSV import hota hai.
-- phone = warden/office ke record wala number (registration me verification ke liye)
CREATE TABLE IF NOT EXISTS hostel_students (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  student_id  VARCHAR(30)  NOT NULL UNIQUE,
  name        VARCHAR(100) NOT NULL,
  phone       VARCHAR(15)  NOT NULL,
  hostel      VARCHAR(50)  NOT NULL,
  room        VARCHAR(20)  NOT NULL,
  status      ENUM('Allowed','Blocked') NOT NULL DEFAULT 'Allowed',
  user_id     INT DEFAULT NULL,                -- register hone par users.id yahan judta hai
  added_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 9. DEFAULT LOGIN ACCOUNTS (taaki SQL import ke turant baad login ho sake)
-- Admin:        ID admin        Password Admin@123    (login ke baad badal do)
-- Demo student: ID 2512105201   Password Student@123
INSERT IGNORE INTO users (name, student_id, email, phone, hostel, room, password, role)
VALUES
 ('Admin', 'admin', 'admin@messmate.com', NULL, NULL, NULL,
  '$2y$10$VMzlI3EhvepZx1uuWMgYGuVnlWHUC0VEFU503HaI86VFkk1m5Wt..', 'admin'),
 ('Rahul Sharma', '2512105201', 'rahul@example.com', '9876543210', 'Boys Hostel A', '204',
  '$2y$10$4FVr9MbEU6HTgBjUQH4VsuIUutRyUhm.hQp5o20S41744ZQ6WGL8G', 'student');

INSERT IGNORE INTO hostel_students (student_id, name, phone, hostel, room, user_id)
SELECT '2512105201', 'Rahul Sharma', '9876543210', 'Boys Hostel A', '204', id
FROM users WHERE student_id = '2512105201';

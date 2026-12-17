-- 1. Create the database
DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

-- 2. Create the classes table
-- Note: Created first because students references it conceptually/via class name
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    department VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 3. Create the students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    class VARCHAR(50) NOT NULL,
    gpa DECIMAL(3, 2) DEFAULT 0.00,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_students_gpa CHECK (gpa >= 0.00 AND gpa <= 4.00),
    CONSTRAINT fk_students_class
        FOREIGN KEY (class) REFERENCES classes (name)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Insert sample data into classes
INSERT INTO classes (name, department) VALUES
('INS3064-01', 'Management Information Systems'),
('INS3064-02', 'Management Information Systems'),
('IB2026-01', 'International Business');

-- 5. Insert sample data into students
INSERT INTO students (student_id, name, email, phone, class, gpa) VALUES
('23070516', 'Pham Thi Ngoc Linh', '23070516@vnu.edu.vn', '0912345678', 'INS3064-02', 3.65),
('23070517', 'Nguyen Quang Minh', '23070517@vnu.edu.vn', '0987654321', 'INS3064-01', 3.40),
('23070518', 'Tran Bao Chau', '23070518@vnu.edu.vn', '0905112233', 'IB2026-01', 3.80);

-- 6. Verify the created records
SELECT * FROM classes;
SELECT * FROM students;
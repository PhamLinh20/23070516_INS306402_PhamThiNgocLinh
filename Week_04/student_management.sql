/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Assignment: INS3064 - Week 04 - Exercise A (Student Database)
 */

-- 1. Create the database
DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

-- 2. Create the classes table first (referenced by students)
CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL UNIQUE,
    department VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 3. Create the students table
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    class_id INT DEFAULT NULL,
    gpa DECIMAL(3, 2) DEFAULT 0.00,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_students_gpa CHECK (gpa >= 0.00 AND gpa <= 4.00),
    CONSTRAINT fk_students_class
        FOREIGN KEY (class_id) REFERENCES classes (class_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Insert sample data (2 classes, 5 students)
INSERT INTO classes (class_name, department) VALUES
('INS3064-01', 'Management Information Systems'),
('INS3064-02', 'Management Information Systems');

INSERT INTO students (student_code, name, email, phone, gender, class_id, gpa) VALUES
('23070516', 'Pham Thi Ngoc Linh', '23070516@vnu.edu.vn', '0912345678', 'Female', 2, 3.65),
('23070517', 'Nguyen Quang Minh', '23070517@vnu.edu.vn', '0987654321', 'Male', 1, 3.40),
('23070518', 'Tran Bao Chau', '23070518@vnu.edu.vn', '0905112233', 'Female', 1, 3.80),
('23070519', 'Le Hoang Nam', '23070519@vnu.edu.vn', '0911223344', 'Male', 2, 3.25),
('23070520', 'Do Thu Trang', '23070520@vnu.edu.vn', '0933445566', 'Other', 2, 3.55);

-- 5. Verify table structures and records
DESCRIBE classes;
DESCRIBE students;
SELECT * FROM classes;
SELECT * FROM students;
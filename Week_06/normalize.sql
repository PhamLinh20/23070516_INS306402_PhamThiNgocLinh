/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Assignment: INS3064 - Week 06 - Exercise C (Normalize This to 3NF)
 */

DROP DATABASE IF EXISTS normalization_db;
CREATE DATABASE normalization_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE normalization_db;

/*
 * Normalization Analysis:
 * - 1NF: Already satisfied (each cell contains an atomic value).
 * - 2NF: Fixed partial dependencies by moving student details to `students`
 *        and course details to `courses`.
 * - 3NF: Fixed transitive dependency (instructor_email depends on instructor,
 *        not course) by extracting `instructors`.
 */

CREATE TABLE students (
    student_id INT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE instructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,
    instructor_name VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE courses (
    course_code VARCHAR(10) PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL,
    instructor_id INT NOT NULL,
    FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE enrollments (
    student_id INT NOT NULL,
    course_code VARCHAR(10) NOT NULL,
    grade VARCHAR(5) DEFAULT NULL,
    semester VARCHAR(20) NOT NULL,
    PRIMARY KEY (student_id, course_code),
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_code) REFERENCES courses(course_code) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Insert normalized sample data
INSERT INTO students (student_id, student_name, student_email) VALUES
(1, 'An Nguyen', 'an@vnu.edu.vn'),
(2, 'Binh Tran', 'binh@vnu.edu.vn'),
(3, 'Chi Le', 'chi@vnu.edu.vn');

INSERT INTO instructors (instructor_name, instructor_email) VALUES
('Dr. Tuan', 'tuan@vnu.edu.vn'),
('Dr. Lan', 'lan@vnu.edu.vn'),
('Dr. Hung', 'hung@vnu.edu.vn');

INSERT INTO courses (course_code, course_name, instructor_id) VALUES
('CS101', 'Intro to CS', 1),
('MA201', 'Linear Algebra', 2),
('PH100', 'Physics I', 3);

INSERT INTO enrollments (student_id, course_code, grade, semester) VALUES
(1, 'CS101', 'A', 'Fall2024'),
(1, 'MA201', 'B+', 'Fall2024'),
(2, 'CS101', 'A-', 'Fall2024'),
(3, 'CS101', 'B', 'Fall2024'),
(3, 'PH100', 'A', 'Spr2025');

-- Verify by reconstructing the original 5 rows
SELECT
    s.student_id,
    s.student_name,
    s.student_email,
    c.course_code,
    c.course_name,
    i.instructor_name,
    i.instructor_email,
    e.grade,
    e.semester
FROM enrollments e
JOIN students s ON e.student_id = s.student_id
JOIN courses c ON e.course_code = c.course_code
JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY s.student_id, c.course_code;
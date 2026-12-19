/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Assignment: INS3064 - Week 04 - Exercise C (Library Database)
 */

-- 1. Create the database
DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

-- 2. Create the books table
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(120) NOT NULL,
    category VARCHAR(80) DEFAULT 'General',
    total_copies INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_books_copies CHECK (available_copies >= 0 AND available_copies <= total_copies)
) ENGINE=InnoDB;

-- 3. Create the members table
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    member_code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    membership_date DATE NOT NULL
) ENGINE=InnoDB;

-- 4. Create the borrowings table (junction table linking books and members)
CREATE TABLE borrowings (
    borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    CONSTRAINT fk_borrowings_member
        FOREIGN KEY (member_id) REFERENCES members (member_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_borrowings_book
        FOREIGN KEY (book_id) REFERENCES books (book_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Insert sample data (5 books, 3 members, 5 borrowings)
INSERT INTO books (isbn, title, author, category, total_copies, available_copies) VALUES
('978-0132350884', 'Clean Code', 'Robert C. Martin', 'Software Engineering', 5, 4),
('978-1449373320', 'Designing Data-Intensive Applications', 'Martin Kleppmann', 'Database', 3, 2),
('978-6041088719', 'Mat Biec', 'Nguyen Nhat Anh', 'Literature', 4, 4),
('978-0134685991', 'Effective Java', 'Joshua Bloch', 'Programming', 4, 3),
('978-0596007126', 'Head First Design Patterns', 'Eric Freeman', 'Software Engineering', 2, 1);

INSERT INTO members (member_code, name, email, phone, is_active, membership_date) VALUES
('MB001', 'Pham Thi Ngoc Linh', '23070516@vnu.edu.vn', '0912345678', 1, '2026-09-01'),
('MB002', 'Nguyen Quang Minh', 'minh.nguyen@example.com', '0987654321', 1, '2026-09-10'),
('MB003', 'Tran Bao Chau', 'chau.tran@example.com', '0905112233', 1, '2026-10-01');

INSERT INTO borrowings (member_id, book_id, borrow_date, due_date, return_date, status) VALUES
(1, 1, '2026-12-01', '2026-12-15', NULL, 'borrowed'),
(2, 2, '2026-12-03', '2026-12-17', NULL, 'borrowed'),
(3, 3, '2026-11-10', '2026-11-24', '2026-11-22', 'returned'),
(1, 4, '2026-11-01', '2026-11-15', NULL, 'overdue'),
(2, 5, '2026-12-05', '2026-12-19', NULL, 'borrowed');

-- 6. Verify records with a JOIN query
SELECT
    br.borrowing_id,
    m.name AS member_name,
    b.title AS book_title,
    br.borrow_date,
    br.due_date,
    br.return_date,
    br.status
FROM borrowings br
JOIN members m ON br.member_id = m.member_id
JOIN books b   ON br.book_id = b.book_id
ORDER BY br.borrow_date DESC;
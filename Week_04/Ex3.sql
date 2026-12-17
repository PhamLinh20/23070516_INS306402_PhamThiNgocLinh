-- 1. Create the database
DROP DATABASE IF EXISTS library_management;
CREATE DATABASE library_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_management;

-- 2. Create the books table
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(120) NOT NULL,
    category VARCHAR(80) DEFAULT 'General',
    total_copies INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Create the readers table
CREATE TABLE readers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reader_code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    membership_date DATE NOT NULL
) ENGINE=InnoDB;

-- 4. Create the borrowings table (Links readers and books)
CREATE TABLE borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reader_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status ENUM('Borrowed', 'Returned', 'Overdue') NOT NULL DEFAULT 'Borrowed',
    CONSTRAINT fk_borrowings_reader
        FOREIGN KEY (reader_id) REFERENCES readers (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_borrowings_book
        FOREIGN KEY (book_id) REFERENCES books (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Insert sample books
INSERT INTO books (isbn, title, author, category, total_copies, available_copies) VALUES
('978-0132350884', 'Clean Code', 'Robert C. Martin', 'Software Engineering', 5, 4),
('978-1449373320', 'Designing Data-Intensive Applications', 'Martin Kleppmann', 'Database', 3, 2),
('978-6041088719', 'Mat Biec', 'Nguyen Nhat Anh', 'Literature', 4, 4);

-- 6. Insert sample readers
INSERT INTO readers (reader_code, name, email, phone, membership_date) VALUES
('RD001', 'Pham Thi Ngoc Linh', '23070516@vnu.edu.vn', '0912345678', '2026-09-01'),
('RD002', 'Nguyen Quang Minh', 'minh.nguyen@example.com', '0987654321', '2026-09-10'),
('RD003', 'Tran Bao Chau', 'chau.tran@example.com', '0905112233', '2026-10-01');

-- 7. Insert sample borrowing records
INSERT INTO borrowings (reader_id, book_id, borrow_date, due_date, return_date, status) VALUES
(1, 1, '2026-12-01', '2026-12-15', NULL, 'Borrowed'),
(2, 2, '2026-12-03', '2026-12-17', NULL, 'Borrowed'),
(3, 3, '2026-11-10', '2026-11-24', '2026-11-22', 'Returned');

-- 8. Verify records with a JOIN query
SELECT 
    br.id AS borrowing_id,
    r.name AS reader_name,
    b.title AS book_title,
    br.borrow_date,
    br.due_date,
    br.status
FROM borrowings br
JOIN readers r ON br.reader_id = r.id
JOIN books b   ON br.book_id = b.id
ORDER BY br.borrow_date DESC;
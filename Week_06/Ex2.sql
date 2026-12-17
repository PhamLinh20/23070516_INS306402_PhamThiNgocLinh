-- 1. Tạo và sử dụng Database
CREATE DATABASE IF NOT EXISTS library_database
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE library_database;

-- 2. Tạo bảng Members (Thành viên / Độc giả)
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20) UNIQUE,
    joined_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tạo bảng Books (Sách)
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    published_year INT,
    total_copies INT NOT NULL DEFAULT 1,       -- Tổng số bản sao trong thư viện
    available_copies INT NOT NULL DEFAULT 1    -- Số bản sao đang có sẵn để mượn
);

-- 4. Tạo bảng Authors (Tác giả)
CREATE TABLE authors (
    author_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    bio TEXT
);

-- 5. Tạo bảng Book_Authors (Bảng trung gian cho quan hệ N:N giữa Books và Authors)
CREATE TABLE book_authors (
    book_id INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES authors(author_id) ON DELETE CASCADE
);

-- 6. Tạo bảng Borrowings (Hồ sơ mượn trả sách)
CREATE TABLE borrowings (
    borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    due_date DATE NOT NULL,                  -- Ngày dự kiến phải trả
    return_date DATE NULL,                   -- Ngày trả thực tế (NULL nếu chưa trả)
    status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed',
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE RESTRICT
);
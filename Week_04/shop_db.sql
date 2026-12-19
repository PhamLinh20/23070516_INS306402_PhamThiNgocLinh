/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Assignment: INS3064 - Week 04 - Exercise B (Product Database)
 */

-- 1. Create the database
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

-- 2. Create the categories table
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL
) ENGINE=InnoDB;

-- 3. Create the products table
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock_qty INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_products_price CHECK (price >= 0),
    CONSTRAINT chk_products_stock CHECK (stock_qty >= 0),
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories (category_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Insert sample data (4 categories, 8 products)
INSERT INTO categories (category_name, description) VALUES
('Electronics', 'Smartphones, laptops, tablets, and accessories'),
('Books', 'Programming textbooks, novels, and reference materials'),
('Clothing', 'Apparel including shirts, jackets, and footwear'),
('Stationery', 'Notebooks, pens, and office supplies');

INSERT INTO products (name, price, stock_qty, is_active, category_id) VALUES
('Laptop ThinkPad E14', 799.99, 15, 1, 1),
('Wireless Mouse Logitech', 24.50, 50, 1, 1),
('USB-C Hub 7-in-1', 39.99, 35, 1, 1),
('Database Design Basics', 35.00, 30, 1, 2),
('PHP & MySQL Guide', 42.00, 20, 1, 2),
('Cotton T-Shirt', 12.99, 100, 1, 3),
('Canvas Jacket', 49.50, 25, 0, 3),
('A5 Dotted Notebook', 8.99, 120, 1, 4);

-- 5. Verify the created records
SELECT * FROM categories;
SELECT * FROM products;
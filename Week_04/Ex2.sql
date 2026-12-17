-- 1. Create the database
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

-- 2. Create the categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL
) ENGINE=InnoDB;

-- 3. Create the products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    category_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Insert sample data into categories
INSERT INTO categories (name, description) VALUES
('Electronics', 'Smartphones, laptops, tablets, and accessories'),
('Books', 'Programming textbooks, novels, and reference materials'),
('Clothing', 'Apparel including shirts, jackets, and footwear');

-- 5. Insert sample data into products
INSERT INTO products (name, price, stock, category_id) VALUES
('Laptop ThinkPad E14', 799.99, 15, 1),
('Wireless Mouse Logitech', 24.50, 50, 1),
('Database Design Basics', 35.00, 30, 2),
('Cotton T-Shirt', 12.99, 100, 3);

-- 6. Verify the created records
SELECT * FROM categories;
SELECT * FROM products;
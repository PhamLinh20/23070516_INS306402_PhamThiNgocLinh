/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Assignment: INS3064 - Week 05 - Exercise C (Reporting)
 */

USE store_db;

-- 1. TOTAL INVENTORY VALUE
SELECT
    COUNT(*) AS total_products,
    SUM(stock) AS total_stock_units,
    SUM(price * stock) AS total_inventory_value
FROM products;

-- 2. STOCK STATUS LABELS USING CASE
SELECT
    id,
    name,
    stock,
    CASE
        WHEN stock = 0 THEN 'Out of Stock'
        WHEN stock < 10 THEN 'Low Stock'
        ELSE 'In Stock'
    END AS stock_status
FROM products
ORDER BY stock ASC;

-- 3. RANK PRODUCTS BY PRICE
SELECT
    id,
    name,
    category,
    price,
    DENSE_RANK() OVER (ORDER BY price DESC) AS price_rank
FROM products;

-- 4. GROUP PRODUCTS INTO PRICE RANGES USING CASE
SELECT
    CASE
        WHEN price < 50 THEN 'Budget (< $50)'
        WHEN price BETWEEN 50 AND 300 THEN 'Mid-range ($50-$300)'
        ELSE 'Premium (> $300)'
    END AS price_range,
    COUNT(*) AS product_count
FROM products
GROUP BY price_range;

-- 5. COMBINED DASHBOARD SUMMARY REPORT
SELECT
    COUNT(*) AS total_products,
    SUM(stock) AS total_stock_units,
    SUM(price * stock) AS total_inventory_value,
    ROUND(AVG(price), 2) AS average_price
FROM products;

-- 6. TOP 3 PRODUCTS BY INVENTORY VALUE
SELECT
    id,
    name,
    price,
    stock,
    (price * stock) AS inventory_value
FROM products
ORDER BY inventory_value DESC
LIMIT 3;
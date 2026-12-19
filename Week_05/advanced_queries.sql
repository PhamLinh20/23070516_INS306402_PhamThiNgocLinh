/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Assignment: INS3064 - Week 05 - Exercise B (Advanced Queries)
 */

USE store_db;

-- 1. GET THE 5 MOST EXPENSIVE PRODUCTS
SELECT *
FROM products
ORDER BY price DESC
LIMIT 5;

-- 2. PAGINATION (LIMIT + OFFSET)
-- Page 1 (records 1 to 3)
SELECT *
FROM products
ORDER BY id ASC
LIMIT 3 OFFSET 0;

-- Page 2 (records 4 to 6)
SELECT *
FROM products
ORDER BY id ASC
LIMIT 3 OFFSET 3;

-- 3. SEARCH PRODUCTS BY NAME (partial match)
SELECT *
FROM products
WHERE name LIKE '%Monitor%';

-- 4. COUNT PRODUCTS BY CATEGORY
SELECT category, COUNT(*) AS total_products
FROM products
GROUP BY category
ORDER BY total_products DESC;

-- 5. AGGREGATE FUNCTIONS: AVG, MIN, MAX, AND TOTAL INVENTORY VALUE
SELECT
    ROUND(AVG(price), 2) AS avg_price,
    MIN(price) AS min_price,
    MAX(price) AS max_price,
    SUM(price * stock) AS total_inventory_value
FROM products;

-- 6. HAVING (filter categories with more than 1 product)
SELECT category, COUNT(*) AS total_products, ROUND(AVG(price), 2) AS avg_price
FROM products
GROUP BY category
HAVING COUNT(*) > 1;
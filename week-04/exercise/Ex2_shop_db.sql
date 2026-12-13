-- =============================================================================
-- Week 04 — Exercise B: Product Database (shop_db)
-- Student: Hoang Thu Hang (23070601)
-- Course: INS3064 — Multimedia Design and Web Development
-- =============================================================================

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE shop_db;

-- Parent table: categories
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Child table: products
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NULL,
    product_name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock_qty INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_product_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    CONSTRAINT chk_product_price CHECK (price >= 0),
    CONSTRAINT chk_product_stock CHECK (stock_qty >= 0)
) ENGINE=InnoDB;

-- Bonus: Insert 4 categories and 8 products
INSERT INTO categories (category_name, description) VALUES
('Smartphones', 'Mobile phones and flagship smartphones'),
('Laptops', 'Ultrabooks, workstation and student laptops'),
('Accessories', 'Chargers, cables, keyboards and mice'),
('Audio', 'Wireless headphones and speakers');

INSERT INTO products (category_id, product_name, description, price, stock_qty, is_active) VALUES
(1, 'iPhone 15 Pro', '256GB Titanium smartphone', 999.00, 18, 1),
(1, 'Samsung Galaxy S24', '256GB AMOLED flagship phone', 849.50, 24, 1),
(2, 'MacBook Air M3', '13-inch laptop with 16GB RAM', 1199.00, 12, 1),
(2, 'Dell XPS 13', 'Compact Windows ultrabook', 1099.00, 9, 1),
(3, 'Anker 65W GaN Charger', 'Dual USB-C fast wall charger', 39.99, 50, 1),
(3, 'Keychron K2 Pro', 'Wireless mechanical keyboard', 99.00, 15, 1),
(4, 'Sony WH-1000XM5', 'Active noise-canceling headphones', 349.00, 10, 1),
(4, 'Legacy Wired Earbuds', 'Discontinued audio accessory', 19.99, 0, 0);

SELECT * FROM categories;
SELECT * FROM products;

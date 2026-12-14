CREATE DATABASE IF NOT EXISTS store_db;
USE store_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_code VARCHAR(20) NOT NULL UNIQUE,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (product_code, product_name, category, price, quantity) VALUES
('BEV-001', 'Bottled Water 500ml', 'Beverages', 15.00, 120),
('SNK-001', 'Potato Chips 60g', 'Snacks', 32.50, 45),
('CAN-001', 'Sardines 155g', 'Canned Goods', 24.00, 3),
('TOI-001', 'Bath Soap', 'Toiletries', 38.75, 60);

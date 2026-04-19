CREATE DATABASE IF NOT EXISTS simple_inventory_tracker;
USE simple_inventory_tracker;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

INSERT INTO products (product_name, category, quantity, price) VALUES
('Notebook', 'Stationery', 12, 3.50),
('Blue Pen', 'Stationery', 4, 1.20),
('USB Drive', 'Electronics', 8, 10.00);

CREATE DATABASE IF NOT EXISTS ecommerce;

USE ecommerce;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL
);

INSERT IGNORE INTO products (name, quantity, price)
VALUES
('Wireless Mouse', 50, 15.99),
('Mechanical Keyboard', 30, 45.00),
('USB-C Cable', 100, 8.99),
('Laptop Stand', 20, 25.50);

CREATE USER IF NOT EXISTS 'customer_user'@'%'
IDENTIFIED BY 'customer123';

CREATE USER IF NOT EXISTS 'admin_user'@'%'
IDENTIFIED BY 'admin123';

GRANT SELECT ON ecommerce.* TO 'customer_user'@'%';

GRANT SELECT, INSERT, UPDATE
ON ecommerce.* TO 'admin_user'@'%';

FLUSH PRIVILEGES;

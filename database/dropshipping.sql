-- =====================================
-- ONLINE DROPSHIPPING MANAGEMENT SYSTEM
-- DATABASE: dropshipping_db
-- =====================================

CREATE DATABASE IF NOT EXISTS dropshipping_db;
USE dropshipping_db;

-- =====================================
-- ADMIN TABLE
-- =====================================
CREATE TABLE admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL
);

INSERT INTO admin (name,email,password)
VALUES ('Admin','admin@gmail.com','admin123');



-- =====================================
-- CUSTOMER TABLE
-- =====================================
CREATE TABLE customer (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    password VARCHAR(100) NOT NULL
);



-- =====================================
-- SUPPLIER TABLE
-- =====================================
CREATE TABLE supplier (
    supplier_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT
);



-- =====================================
-- PRODUCT TABLE
-- =====================================
CREATE TABLE product (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    description TEXT,
    image VARCHAR(200),
    supplier_id INT NULL,
    FOREIGN KEY (supplier_id) REFERENCES supplier(supplier_id)
        ON DELETE SET NULL
);



-- =====================================
-- ORDERS TABLE
-- =====================================
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    status VARCHAR(50) DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (customer_id) REFERENCES customer(customer_id)
        ON DELETE CASCADE,

    FOREIGN KEY (product_id) REFERENCES product(product_id)
        ON DELETE CASCADE
);



-- =====================================
-- COMMISSION TABLE (OPTIONAL)
-- =====================================
CREATE TABLE commission (
    commission_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    commission_percent INT DEFAULT 10,
    commission_amount DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON DELETE CASCADE
);



-- =====================================
-- SAMPLE PRODUCTS (OPTIONAL DATA)
-- =====================================
INSERT INTO product (name,price,description,image)
VALUES
('Smart Watch',1499,'Fitness tracking smart watch','product1.jpg'),
('Wireless Headphones',999,'Noise cancellation headphones','product2.jpg'),
('Bluetooth Speaker',799,'Portable speaker with bass','product3.jpg');

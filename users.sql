CREATE DATABASE IF NOT EXISTS ecommerce;
USE ecommerce;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Updated Orders table with shipping and payment details
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255),
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2),
    status VARCHAR(20) DEFAULT 'active',
    name VARCHAR(255),
    address TEXT,
    mobile VARCHAR(20),
    pincode VARCHAR(10),
    payment_method VARCHAR(50)
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_name VARCHAR(255),
    product_price DECIMAL(10,2),
    quantity INT,
    product_image VARCHAR(255),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    product_image VARCHAR(255),
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50),
    stock INT NOT NULL DEFAULT 0
);

-- Sample Laptop Products
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Macbook M1', 'Specs: Intel i5, 8GB RAM, 512GB SSD, 15.6\" Display', 125000, 'mac.jpg', 'laptop', 10),
('Ausu Rog Pro', 'Specs: Intel i7, 16GB RAM, 1TB SSD, 14\" Display', 89000, 'asus.jpg', 'laptop', 8),
('Dell Book', 'Specs: Ryzen 7, 16GB RAM, 512GB SSD, 15.6\" FHD Display', 70000, 'dell.jpg', 'laptop', 12);

-- Sample Mobile Products
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Samsung Galaxy S21', 'Specs: 8GB RAM, 128GB Storage, 6.2\" Display', 55000, 'samsung.jpg', 'mobile', 15),
('Apple iPhone 13', 'Specs: 4GB RAM, 128GB Storage, 6.1\" Display', 65000, 'google.jpg', 'mobile', 10),
('Samsung QLED', '50\" QLED, 4K UHD, Smart TV', 80000, 'samsungs.jpg', 'mobile', 9);

-- Sample Headphone Products
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Sony WH-1000XM4', 'Noise Cancelling, Wireless, 30h Battery', 25000, 'headphone.jpg', 'headphone', 25),
('Samsung Buds Pro', 'Wireless, ANC, 18h Battery', 12000, 'headphone2.jpg', 'headphone', 30),
('Boat Rockerz', 'Bluetooth, 20h Battery, Deep Bass', 3000, 'headphone1.jpg', 'headphone', 40);

-- Sample TV Products
INSERT INTO products (name, description, price, image, category, stock) VALUES
('LG OLED55', '55\" OLED, 4K UHD, Smart TV', 90000, 'tv.jpg', 'tv', 7),
('LG Velvet', 'Specs: 6GB RAM, 128GB Storage, 6.8\" Display', 40000, 'lg.jpg', 'tv', 20),
('Sony Bravia', '43\" LED, Full HD, Smart TV', 60000, 'sony.jpg', 'tv', 11);

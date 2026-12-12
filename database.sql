-- Apple Clone Website - Database Setup
CREATE DATABASE IF NOT EXISTS apple_clone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE apple_clone;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    image VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    pincode VARCHAR(20) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    status VARCHAR(30) NOT NULL DEFAULT 'Placed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- Demo admin login:
-- Email: admin@appleclone.com
-- Password: admin123
INSERT INTO admins (name, email, password)
SELECT 'Administrator', 'admin@appleclone.com',
       '$2y$12$EqMyXIKG57ZifKdX3SBfoeleRwoOMVhNbuTjiUjVB.QaoGs2P.mGu'
WHERE NOT EXISTS (
    SELECT 1 FROM admins WHERE email='admin@appleclone.com'
);

-- Demo products. These image names match the files in assets/.
INSERT INTO products (product_name, category, price, image, description)
SELECT 'iPhone', 'iPhone', 79900, 'iphone.jpg', 'A powerful iPhone with a beautiful display, excellent camera and smooth performance.'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE product_name='iPhone');

INSERT INTO products (product_name, category, price, image, description)
SELECT 'iPad', 'iPad', 59900, 'ipad.jpg', 'A versatile iPad for study, creativity, entertainment and everyday work.'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE product_name='iPad');

INSERT INTO products (product_name, category, price, image, description)
SELECT 'MacBook', 'Mac', 129900, 'mac.jpg', 'A sleek Mac experience designed for productivity, creativity and performance.'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE product_name='MacBook');

INSERT INTO products (product_name, category, price, image, description)
SELECT 'Apple Watch', 'Watch', 49900, 'watch.jpg', 'Stay active, connected and informed with Apple Watch.'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE product_name='Apple Watch');

INSERT INTO products (product_name, category, price, image, description)
SELECT 'AirPods', 'AirPods', 24900, 'airpods.jpg', 'Wireless audio with a simple, magical listening experience.'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE product_name='AirPods');

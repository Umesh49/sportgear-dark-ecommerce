-- Create Database
CREATE DATABASE IF NOT EXISTS sportgear;
USE sportgear;

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    postcode VARCHAR(10) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
);

-- PRODUCTS TABLE
CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    sku VARCHAR(50) UNIQUE NOT NULL,
    image_url VARCHAR(255) DEFAULT 'https://via.placeholder.com/300',
    is_sale TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category)
);

-- ORDERS TABLE
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_id_display VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_address VARCHAR(255) NOT NULL,
    city VARCHAR(50) NOT NULL,
    postcode VARCHAR(10) NOT NULL,
    country VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- ORDER ITEMS TABLE
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE RESTRICT,
    INDEX idx_order (order_id)
);

-- CONTACT MESSAGES TABLE
CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    read_status TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created (created_at)
);

-- PRODUCT DETAILS TABLE
CREATE TABLE IF NOT EXISTS product_details (
    detail_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    material VARCHAR(255),
    weight VARCHAR(100),
    sizes VARCHAR(100),
    warranty VARCHAR(150),
    features TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- INSERT ADMIN USER
INSERT INTO users (fullname, email, password, phone, address, postcode, is_admin) VALUES 
('Admin User', 'admin@sportgear.com', 'admin123', '+44 (0)20 1234 5678', '123 Admin Street', 'M1 1JG', 1);

-- INSERT  USER
INSERT INTO users (fullname, email, password, phone, address, postcode, is_admin)
VALUES ('James McAllister','james.mcallister@example.com','James@123', '+44 7700 900123','42 High Street, Edinburgh, Scotland','EH1 1SG', 0);

-- INSERT PRODUCTS
INSERT INTO products (product_name, category, description, price, stock_quantity, sku, image_url, is_sale) VALUES 
('Pro Running Shoes', 'footwear', 'High-performance running shoes with advanced cushioning technology', 129.99, 15, 'PROD-001', 'https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg?w=400&h=400&fit=crop', 1),
('Athletic T-Shirt', 'clothing', 'Breathable athletic t-shirt for all sports activities', 34.99, 45, 'PROD-002', 'https://images.pexels.com/photos/3622622/pexels-photo-3622622.jpeg?w=400&h=400&fit=crop', 0),
('Sports Backpack', 'accessories', 'Durable backpack with multiple compartments and storage', 79.99, 20, 'PROD-003', 'https://images.pexels.com/photos/1906435/pexels-photo-1906435.jpeg?w=400&h=400&fit=crop', 0),
('Professional Soccer Ball', 'equipment', 'Official size soccer ball for training and matches', 49.99, 30, 'PROD-004', 'https://images.pexels.com/photos/114296/pexels-photo-114296.jpeg?w=400&h=400&fit=crop', 1),
('Training Shorts', 'clothing', 'Lightweight training shorts with moisture-wicking', 44.99, 35, 'PROD-005', 'https://images.pexels.com/photos/3622620/pexels-photo-3622620.jpeg?w=400&h=400&fit=crop', 0),
('Basketball Shoes', 'footwear', 'High-top basketball shoes with ankle support', 139.99, 12, 'PROD-006', 'https://images.pexels.com/photos/2529157/pexels-photo-2529157.jpeg?w=400&h=400&fit=crop', 0),
('Sports Watch', 'accessories', 'Fitness tracking sports watch with heart rate monitor', 199.99, 8, 'PROD-007', 'https://images.pexels.com/photos/437037/pexels-photo-437037.jpeg?w=400&h=400&fit=crop', 0),
('Tennis Racket', 'equipment', 'Professional tennis racket for advanced players', 159.99, 5, 'PROD-008', 'https://images.pexels.com/photos/5361637/pexels-photo-5361637.jpeg?w=400&h=400&fit=crop', 0);

-- INSERT PRODUCT DETAILS
INSERT INTO product_details (product_id, material, weight, sizes, warranty, features) VALUES
(1, 'Premium breathable mesh with rubber sole', '280g per pair', '6-14 UK', '1 Year manufacturer warranty', 'Cushioned insole,Breathable mesh,Water resistant,Durable rubber sole'),
(2, '100% Polyester blend', '180g', 'XS-3XL', '6 Month quality guarantee', 'Moisture-wicking,Quick-dry technology,Comfortable fit,Easy care'),
(3, 'High-grade nylon with padding', '450g', NULL, '2 Year manufacturer warranty', 'Water resistant,Padded compartments,Adjustable straps,Laptop pocket'),
(4, 'Premium synthetic leather', '410g', NULL, '1 Year manufacturer warranty', 'Professional grade,Excellent durability,Certified official size,High performance'),
(5, 'Polyester blend', '200g', 'S-XXL', '6 Month guarantee', 'Lightweight,Moisture-wicking,Elastic waistband,Quick dry'),
(6, 'Synthetic leather and mesh', '320g per pair', '6-12 UK', '1 Year warranty', 'Ankle support,Shock absorption,Non-slip sole,Comfort padding'),
(7, 'Silicone and reinforced plastic', '100g', NULL, '2 Year warranty', 'Heart rate monitor,Fitness tracking,Water resistant,Long battery life'),
(8, 'Graphite composite', '295g', NULL, '1 Year manufacturer warranty', 'Professional balance,Durable frame,Comfort grip,High tension strings');

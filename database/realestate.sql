-- ============================
-- CREATE DATABASE
-- ============================
CREATE DATABASE IF NOT EXISTS dreame_cart;
USE dreame_cart;

-- ============================
-- USERS TABLE
-- ============================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    role ENUM('customer','vendor','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================
-- PROPERTIES TABLE
-- ============================
CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL,
    location VARCHAR(255),
    image VARCHAR(255),
    owner_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================
-- VENDORS TABLE
-- ============================
CREATE TABLE IF NOT EXISTS vendors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(15),
    service_type ENUM('interior','construction','materials') NOT NULL,
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================
-- INTERIOR DESIGNS TABLE
-- ============================
CREATE TABLE IF NOT EXISTS interiors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(12,2),
    image VARCHAR(255),
    vendor_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE CASCADE
);

-- ============================
-- SAMPLE DATA (OPTIONAL)
-- ============================
INSERT INTO users (name, email, password, phone, role)
VALUES 
('Admin User', 'admin@dreamecart.com', 'admin123', '9999999999', 'admin')
ON DUPLICATE KEY UPDATE email=email;

INSERT INTO vendors (name, email, phone, service_type, address)
VALUES 
('Dream Interiors', 'interior@dreamecart.com', '8888888888', 'interior', 'Hyderabad, India')
ON DUPLICATE KEY UPDATE email=email;

INSERT INTO properties (title, description, price, location, image, owner_id)
VALUES 
('Luxury Apartment', '3 BHK luxury apartment with modern facilities.', 7500000, 'Hyderabad, India', 'property-sample.jpg', 1)
ON DUPLICATE KEY UPDATE title=title;

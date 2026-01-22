-- MobifiXX Mobile Repair Shop Database Schema
-- Created: 2026-01-22

CREATE DATABASE IF NOT EXISTS mobile_repair_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mobile_repair_shop;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    brands_supported VARCHAR(255),
    price_from DECIMAL(10, 2),
    repair_time VARCHAR(50),
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (is_active),
    INDEX idx_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Accessories Table
CREATE TABLE IF NOT EXISTS accessories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2),
    image_url VARCHAR(255),
    is_available TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_available (is_available)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mobiles Table
CREATE TABLE IF NOT EXISTS mobiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(50) NOT NULL,
    model VARCHAR(100) NOT NULL,
    condition ENUM('new', 'used') DEFAULT 'new',
    price DECIMAL(10, 2),
    description TEXT,
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_brand (brand),
    INDEX idx_available (is_available)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Repair Enquiries Table
CREATE TABLE IF NOT EXISTS repair_enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    mobile_number VARCHAR(20) NOT NULL,
    phone_brand VARCHAR(50),
    phone_model VARCHAR(100),
    issue_description TEXT NOT NULL,
    status ENUM('pending', 'in-progress', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Shop Settings Table
CREATE TABLE IF NOT EXISTS shop_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin, password: admin123)
-- Password is hashed using bcrypt
INSERT INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@mobifixx.com');

-- Insert default services
INSERT INTO services (name, description, brands_supported, price_from, repair_time, display_order) VALUES
('Screen Replacement', 'Professional screen replacement with genuine quality parts. Get your cracked or damaged screen fixed quickly.', 'Samsung, Redmi, Vivo, Oppo, Realme, Apple', 999.00, '30-60 minutes', 1),
('Battery Replacement', 'Replace your old or damaged battery with a high-quality replacement. Restore your phone\'s battery life.', 'Samsung, Redmi, Vivo, Oppo, Realme, Apple', 499.00, '20-30 minutes', 2),
('Charging Port Repair', 'Fix charging issues with professional charging port repair or replacement service.', 'Samsung, Redmi, Vivo, Oppo, Realme, Apple', 399.00, '30-45 minutes', 3),
('Speaker/Mic Issues', 'Resolve audio problems including speaker, microphone, and earpiece issues.', 'Samsung, Redmi, Vivo, Oppo, Realme, Apple', 599.00, '30-60 minutes', 4),
('Software Issues', 'Fix software problems, virus removal, OS updates, and performance optimization.', 'Samsung, Redmi, Vivo, Oppo, Realme, Apple', 299.00, '45-90 minutes', 5);

-- Insert default accessories
INSERT INTO accessories (category, name, description, price, is_available, display_order) VALUES
('Back Covers', 'Premium Silicon Back Cover', 'Soft silicon back cover with shock absorption', 199.00, 1, 1),
('Back Covers', 'Designer Hard Case', 'Stylish designer hard case with premium finish', 299.00, 1, 2),
('Pouches', 'Leather Flip Cover', 'Premium leather flip cover with card slots', 499.00, 1, 3),
('Pouches', 'Wallet Case', 'Multi-functional wallet case with stand', 399.00, 1, 4),
('Tempered Glass', '9H Tempered Glass', 'Premium 9H hardness tempered glass screen protector', 149.00, 1, 5),
('Tempered Glass', 'Privacy Tempered Glass', 'Anti-spy privacy screen protector', 249.00, 1, 6),
('Chargers & Cables', 'Fast Charger 18W', 'Quick charge 3.0 fast charger', 399.00, 1, 7),
('Chargers & Cables', 'Type-C Cable', 'Durable braided Type-C charging cable', 149.00, 1, 8),
('Earphones', 'Wired Earphones', 'High-quality wired earphones with mic', 299.00, 1, 9),
('Earphones', 'Bluetooth Earbuds', 'True wireless Bluetooth earbuds', 999.00, 1, 10);

-- Insert default shop settings
INSERT INTO shop_settings (setting_key, setting_value) VALUES
('shop_name', 'MobifiXX'),
('shop_tagline', 'You Break It We Fixx It'),
('phone_number', '+91 99647 86858'),
('whatsapp_number', '+919964786858'),
('email', 'info@mobifixx.com'),
('address', 'Shop No. 123, Main Market, Your City - 123456'),
('business_hours', 'Mon-Sat: 10:00 AM - 8:00 PM, Sun: Closed'),
('google_maps_lat', '0'),
('google_maps_lng', '0'),
('google_maps_embed', '');

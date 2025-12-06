-- ============================================
-- Razer Website Database Schema
-- Course: Web Programming 1 (WP1)
-- Database: MySQL
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS razer_website;
USE razer_website;

-- ============================================
-- Table: users
-- Purpose: Store user registration and authentication data
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: products
-- Purpose: Store Razer product information for display and admin management
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT NOT NULL,
    specifications TEXT,
    image_url VARCHAR(255),
    stock_quantity INT DEFAULT 0,
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_featured (featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Insert Default Admin User
-- Username: admin
-- Password: admin123 (hashed with password_hash)
-- ============================================
INSERT INTO users (username, email, password, full_name) VALUES
('admin', 'admin@razer.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');
-- Note: Password is 'admin123' - Change this in production!

-- ============================================
-- Insert Sample Razer Products
-- One product from each category: Laptop, Mouse, Keyboard, Headset
-- ============================================

-- Gaming Laptop
INSERT INTO products (product_name, category, price, description, specifications, image_url, stock_quantity, featured) VALUES
(
    'Razer Blade 15',
    'Laptop',
    1999.99,
    'The Razer Blade 15 is the ultimate gaming laptop, featuring a sleek aluminum chassis, powerful graphics, and a stunning display. Built for gamers and creators who demand the best performance.',
    'Display: 15.6" FHD 144Hz | Processor: Intel Core i7-13800H | Graphics: NVIDIA GeForce RTX 4060 | RAM: 16GB DDR5 | Storage: 1TB SSD | Battery: 80Wh | Weight: 2.01kg',
    'images/blade15.jpg',
    15,
    TRUE
);

-- Gaming Mouse
INSERT INTO products (product_name, category, price, description, specifications, image_url, stock_quantity, featured) VALUES
(
    'Razer DeathAdder V3',
    'Mouse',
    69.99,
    'The Razer DeathAdder V3 is an iconic ergonomic gaming mouse, reimagined and refined with cutting-edge technology. Experience lightning-fast responsiveness and unmatched comfort.',
    'Sensor: Focus Pro 30K Optical Sensor | DPI: 30,000 | Buttons: 5 Programmable | Switches: Optical Mouse Switches Gen-3 | Connectivity: Wireless/Wired | Weight: 59g',
    'images/deathadder_v3.jpg',
    50,
    TRUE
);

-- Gaming Keyboard
INSERT INTO products (product_name, category, price, description, specifications, image_url, stock_quantity, featured) VALUES
(
    'Razer BlackWidow V4 Pro',
    'Keyboard',
    229.99,
    'The Razer BlackWidow V4 Pro is the ultimate mechanical gaming keyboard, loaded with advanced features including a command dial, extra macro keys, and Razer Chroma RGB lighting.',
    'Switches: Razer Green Mechanical | Layout: Full-size with Numpad | RGB: Razer Chroma RGB (16.8M colors) | Features: Command Dial, Macro Keys, Underglow | Wrist Rest: Plush Leatherette',
    'images/blackwidow_v4.jpg',
    30,
    TRUE
);

-- Gaming Headset
INSERT INTO products (product_name, category, price, description, specifications, image_url, stock_quantity, featured) VALUES
(
    'Razer Kraken V3 Pro',
    'Headset',
    149.99,
    'The Razer Kraken V3 Pro is a wireless gaming headset with Razer HyperSense haptic technology, delivering total audio immersion with tactile feedback. Features THX Spatial Audio for precise positional sound.',
    'Drivers: Razer TriForce Titanium 50mm | Audio: THX Spatial Audio | Haptics: Razer HyperSense | Connectivity: Razer HyperSpeed Wireless | Battery: 28 hours | Weight: 415g',
    'images/kraken_v3_pro.jpg',
    25,
    TRUE
);

-- ============================================
-- Additional Products for variety
-- ============================================
INSERT INTO products (product_name, category, price, description, specifications, image_url, stock_quantity, featured) VALUES
(
    'Razer Viper V3 Pro',
    'Mouse',
    159.99,
    'The ultimate esports gaming mouse with HyperSpeed wireless technology and the Focus Pro 35K sensor for unparalleled precision.',
    'Sensor: Focus Pro 35K | DPI: 35,000 | Weight: 54g | Connectivity: HyperSpeed Wireless | Battery: 95 hours | Switches: Optical Gen-3',
    'images/viper_v3.jpg',
    40,
    FALSE
);

INSERT INTO products (product_name, category, price, description, specifications, image_url, stock_quantity, featured) VALUES
(
    'Razer Huntsman V2',
    'Keyboard',
    189.99,
    'Lightning-fast gaming keyboard with Razer Optical Switches for instant actuation and a premium typing experience.',
    'Switches: Razer Optical Purple | Layout: Full-size | RGB: Razer Chroma RGB | Features: Media Keys, Volume Wheel | Wrist Rest: Ergonomic',
    'images/huntsman_v2.jpg',
    35,
    FALSE
);

-- ============================================
-- End of Database Schema
-- ============================================

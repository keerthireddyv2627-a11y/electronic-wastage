-- ecowaste.sql
CREATE DATABASE IF NOT EXISTS ecowaste_db;
USE ecowaste_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Recycling requests (for user dashboard)
CREATE TABLE recycle_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    waste_type VARCHAR(100),
    weight_kg DECIMAL(5,2),
    pickup_date DATE,
    status ENUM('pending', 'approved', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert admin account (password = admin123) - use bcrypt hash
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@ecowaste.com', '$2y$10$YourHashHere', 'admin');
-- NOTE: After creating files, register an admin manually or use this hash for 'admin123'
-- Better: first run register.php to create an admin, or update hash via script.
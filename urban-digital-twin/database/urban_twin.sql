-- Create Database
CREATE DATABASE IF NOT EXISTS urban_twin_db;
USE urban_twin_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'citizen') DEFAULT 'citizen',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Issues Table
CREATE TABLE IF NOT EXISTS issues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    image_path VARCHAR(255),
    status ENUM('pending', 'in-progress', 'resolved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_category (category),
    INDEX idx_location (latitude, longitude)
);

-- Insert Admin Account
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert Sample Citizen Account
INSERT INTO users (name, email, password, role) VALUES 
('John Citizen', 'citizen@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'citizen');

-- Insert Sample Issues
INSERT INTO issues (user_id, title, description, category, latitude, longitude, status) VALUES
(2, 'Pothole on Main Street', 'Large pothole causing traffic issues', 'Roads', 40.7128, -74.0060, 'pending'),
(2, 'Street Light Not Working', 'Corner of 5th and Main - dangerous at night', 'Lighting', 40.7130, -74.0055, 'in-progress'),
(2, 'Garbage Overflow', 'Public bin hasn''t been emptied for a week', 'Sanitation', 40.7125, -74.0065, 'resolved');

-- Create indexes for better performance
CREATE INDEX idx_issues_user ON issues(user_id);
CREATE INDEX idx_issues_created ON issues(created_at);
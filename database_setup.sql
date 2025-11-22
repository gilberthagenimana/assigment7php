-- Database Setup for Pharmacy Management System with Authentication
-- Run this SQL to create the users table

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('doctor','nurse','pharmacist','staff') NOT NULL DEFAULT 'nurse',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default doctor account (password: tumba123) - change after first login
INSERT INTO users (username, email, password, full_name, role)
SELECT 'gilbert', 'gilbert@example.com', '$2y$10$JqFzZl8aMPIY4/KR3WYZo.FF3YADFQXiu3i0d3P7t7yLKWHSzq8P2', 'Gilbert Tumba', 'doctor'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'gilbert');


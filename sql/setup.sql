-- Lost and Found CMS Database Setup
-- Create database and tables for the lost and found system

CREATE DATABASE IF NOT EXISTS lost_found_cms;
USE lost_found_cms;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Items table for lost and found items
CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    status ENUM('lost', 'found') NOT NULL,
    location VARCHAR(200) NOT NULL,
    date_lost_found DATE NOT NULL,
    contact_info TEXT,
    image_path VARCHAR(255),
    is_resolved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Categories table for predefined categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default categories
INSERT INTO categories (name, description) VALUES
('Electronics', 'Phones, laptops, tablets, cameras, etc.'),
('Clothing', 'Jackets, bags, shoes, accessories'),
('Documents', 'ID cards, passports, licenses, certificates'),
('Keys', 'House keys, car keys, key chains'),
('Jewelry', 'Rings, necklaces, watches, bracelets'),
('Books', 'Textbooks, novels, notebooks'),
('Sports Equipment', 'Balls, rackets, gym equipment'),
('Personal Items', 'Wallets, purses, glasses, umbrellas'),
('Toys', 'Children toys, games, stuffed animals'),
('Other', 'Items that don\'t fit other categories');

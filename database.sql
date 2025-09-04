CREATE DATABASE IF NOT EXISTS ecommerce;
USE ecommerce;

-- Users table for login/signup
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Payments table (with username column)
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,  -- who made the payment
    name VARCHAR(100) NOT NULL,      -- full name entered in form
    amount DECIMAL(10,2) NOT NULL,   -- payment amount
    transaction VARCHAR(100) NOT NULL, -- transaction id
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


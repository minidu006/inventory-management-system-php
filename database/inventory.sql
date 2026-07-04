-- ============================================
-- Inventory Management System
-- Database: inventory_db
-- ============================================
-- This SQL file creates the complete database
-- schema for the Inventory Management System.
-- Import this file using phpMyAdmin or MySQL CLI.
-- ============================================

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `inventory_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `inventory_db`;

-- ============================================
-- TABLE: users
-- Stores system user accounts and credentials
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fullname` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: categories
-- Product categories for organizing inventory
-- ============================================
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_name` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: suppliers
-- Supplier contact information
-- ============================================
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `supplier_name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `address` TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: products
-- Core inventory items with category & supplier links
-- ============================================
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `supplier_id` INT NOT NULL,
  `product_name` VARCHAR(200) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  `quantity` INT NOT NULL DEFAULT 0,
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  -- Foreign key to categories table
  CONSTRAINT `fk_product_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  -- Foreign key to suppliers table
  CONSTRAINT `fk_product_supplier`
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: stock_history
-- Tracks all stock in/out transactions
-- ============================================
CREATE TABLE IF NOT EXISTS `stock_history` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL,
  `transaction_type` ENUM('in', 'out') NOT NULL,
  `quantity` INT NOT NULL,
  `transaction_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  -- Foreign key to products table
  CONSTRAINT `fk_stock_product`
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- SEED DATA: Default admin user
-- Email: admin@admin.com
-- Password: admin123 (hashed with password_hash)
-- ============================================
INSERT INTO `users` (`fullname`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@admin.com', '$2y$10$xN5ZzGKmvHGFaNlOkYieAe1r0hPSLqBOuBJGEH9KH8SuXpGCGSGOi', 'admin');
-- NOTE: The hash above corresponds to 'admin123'.
-- If login fails, run setup.php to regenerate the hash for your PHP version.

-- ============================================
-- SEED DATA: Sample categories
-- ============================================
INSERT INTO `categories` (`category_name`) VALUES
('Electronics'),
('Furniture'),
('Stationery'),
('Clothing'),
('Food & Beverages');

-- ============================================
-- SEED DATA: Sample suppliers
-- ============================================
INSERT INTO `suppliers` (`supplier_name`, `phone`, `email`, `address`) VALUES
('TechWorld Supplies', '+1-555-0101', 'info@techworld.com', '123 Tech Street, Silicon Valley, CA'),
('Office Essentials Ltd', '+1-555-0202', 'sales@officeessentials.com', '456 Business Ave, New York, NY'),
('Global Traders Inc', '+1-555-0303', 'contact@globaltraders.com', '789 Trade Blvd, Chicago, IL');

-- ============================================
-- SEED DATA: Sample products
-- ============================================
INSERT INTO `products` (`category_id`, `supplier_id`, `product_name`, `description`, `price`, `quantity`) VALUES
(1, 1, 'Wireless Mouse', 'Ergonomic wireless mouse with USB receiver', 25.99, 150),
(1, 1, 'Mechanical Keyboard', 'RGB mechanical keyboard with blue switches', 79.99, 85),
(2, 2, 'Office Chair', 'Adjustable ergonomic office chair with lumbar support', 249.99, 30),
(3, 2, 'A4 Paper Ream', '500 sheets of premium A4 printing paper', 8.50, 500),
(4, 3, 'Work Polo Shirt', 'Cotton blend polo shirt for office wear', 35.00, 200),
(1, 1, 'USB-C Hub', '7-in-1 USB-C hub with HDMI and ethernet', 45.99, 5),
(3, 2, 'Ballpoint Pens (Box)', 'Box of 50 blue ballpoint pens', 12.99, 8);

-- ============================================
-- SEED DATA: Sample stock history
-- ============================================
INSERT INTO `stock_history` (`product_id`, `transaction_type`, `quantity`, `transaction_date`) VALUES
(1, 'in', 200, '2025-06-01 10:00:00'),
(1, 'out', 50, '2025-06-15 14:30:00'),
(2, 'in', 100, '2025-06-02 09:00:00'),
(2, 'out', 15, '2025-06-20 11:00:00'),
(3, 'in', 50, '2025-06-05 08:00:00'),
(3, 'out', 20, '2025-06-25 16:00:00'),
(4, 'in', 600, '2025-06-10 12:00:00'),
(4, 'out', 100, '2025-06-28 10:00:00'),
(6, 'in', 10, '2025-06-15 09:00:00'),
(6, 'out', 5, '2025-06-30 15:00:00');

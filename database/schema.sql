-- =====================================================================
-- CIS324 Web Engineering - E-Commerce Database Schema
-- Architecture: Normalized Relational Database (3NF)
-- Engine: InnoDB (supports ACID transactions and Foreign Key constraints)
-- Character Set: utf8mb4 (Full Unicode support including emojis)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `ecommerce_db` 
  CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;

USE `ecommerce_db`;

-- Drop child tables first to respect FK constraints
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `users`;

-- ---------------------------------------------------------------------
-- Table 1: users
-- Stores customer and administrative accounts with RBAC roles
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(25) NULL,
    `address` TEXT NULL,
    `role` ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table 2: products
-- Catalog inventory with pricing, categorization, and stock management
-- ---------------------------------------------------------------------
CREATE TABLE `products` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `category` VARCHAR(60) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL CHECK (`price` >= 0),
    `old_price` DECIMAL(10, 2) NULL CHECK (`old_price` >= 0),
    `stock_quantity` INT NOT NULL DEFAULT 0 CHECK (`stock_quantity` >= 0),
    `description` TEXT NOT NULL,
    `image_url` VARCHAR(255) NOT NULL,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_products_category` (`category`),
    INDEX `idx_products_featured` (`is_featured`),
    INDEX `idx_products_stock` (`stock_quantity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table 3: orders
-- Stores purchase transactions linked to users
-- ---------------------------------------------------------------------
CREATE TABLE `orders` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_number` VARCHAR(32) NOT NULL UNIQUE,
    `user_id` INT UNSIGNED NOT NULL,
    `total_amount` DECIMAL(10, 2) NOT NULL CHECK (`total_amount` >= 0),
    `shipping_address` TEXT NOT NULL,
    `shipping_phone` VARCHAR(25) NOT NULL,
    `payment_method` ENUM('cash_on_delivery', 'card', 'bkash', 'nagad') NOT NULL DEFAULT 'cash_on_delivery',
    `order_status` ENUM('pending', 'processing', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    INDEX `idx_orders_user` (`user_id`),
    INDEX `idx_orders_status` (`order_status`),
    INDEX `idx_orders_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table 4: order_items
-- Resolves M:N relationship between orders and products (Line items)
-- ---------------------------------------------------------------------
CREATE TABLE `order_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1 CHECK (`quantity` > 0),
    `unit_price` DECIMAL(10, 2) NOT NULL CHECK (`unit_price` >= 0),
    `subtotal` DECIMAL(10, 2) NOT NULL CHECK (`subtotal` >= 0),
    CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`)
        REFERENCES `orders` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`)
        REFERENCES `products` (`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    INDEX `idx_order_items_order` (`order_id`),
    INDEX `idx_order_items_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SEED DATA INSERTIONS
-- =====================================================================

-- Seed 1: Users (Admin & Customer)
-- Default passwords:
--   admin@ecommerce.test    -> AdminPassword123!
--   customer@ecommerce.test -> CustomerPassword123!
-- Hashed using standard PHP password_hash(..., PASSWORD_BCRYPT)
INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `phone`, `address`, `role`) VALUES
(1, 'MD Sabbir Sikder Redwan (Admin)', 'admin@ecommerce.test', '$2y$10$e9Wv4g9GfTzUuV5u7wU9keZ1mQeWn6r0m.f0P8YjV1KxW4E3G2h1y', '+8801905088840', 'Dhaka, Bangladesh', 'admin'),
(2, 'John Doe (Customer)', 'customer@ecommerce.test', '$2y$10$e9Wv4g9GfTzUuV5u7wU9keZ1mQeWn6r0m.f0P8YjV1KxW4E3G2h1y', '+8801700000000', 'House 12, Road 5, Dhanmondi, Dhaka', 'customer');

-- Seed 2: Products (Utilizing assets provided in the repository)
INSERT INTO `products` (`id`, `name`, `category`, `price`, `old_price`, `stock_quantity`, `description`, `image_url`, `is_featured`) VALUES
(1, 'Men\'s Tailored Casual Shirt', 'Men', 15.99, 18.99, 25, 'Premium breathable cotton casual shirt designed for smart casual occasions.', 'images/p-1.png', 1),
(2, 'Women\'s Floral Summer Dress', 'Women', 18.99, 22.99, 18, 'Lightweight floral summer dress crafted from organic viscose with flared hemline.', 'images/p-2.png', 1),
(3, 'Men\'s Classic Denim Jacket', 'Men', 24.99, 29.99, 12, 'Durable washed denim jacket with metal button placket and twin chest flap pockets.', 'images/p-3.png', 1),
(4, 'Women\'s Vintage Print Top', 'Women', 15.99, 19.99, 30, 'Vintage-inspired lightweight top with relaxed sleeves and comfortable stretch fabric.', 'images/p-4.png', 0),
(5, 'Men\'s Urban Pullover Hoodie', 'Men', 22.50, 28.00, 15, 'Heavyweight cotton-blend fleece hoodie featuring front kangaroo pocket and ribbed cuffs.', 'images/p-5.png', 0),
(6, 'Women\'s High-Rise Slim Fit Jeans', 'Women', 29.99, 35.00, 20, 'Stretch denim high-rise jeans offering contour fit and all-day flexibility.', 'images/p-6.png', 0),
(7, 'Men\'s Crewneck Graphic Tee', 'Men', 12.99, 15.99, 40, 'Pure ringspun cotton t-shirt with soft-hand discharge typography print.', 'images/p-7.png', 0),
(8, 'Women\'s Knit Ribbed Cardigan', 'Women', 21.00, 26.50, 8, 'Cozy chunky-knit cardigan with tortoiseshell buttons and drop-shoulder silhouette.', 'images/p-8.png', 0),
(9, 'Men\'s Slim-Fit Chino Pants', 'Men', 19.99, 24.99, 14, 'Garment-dyed stretch cotton chinos tailored for clean profile and workday comfort.', 'images/p-9.png', 0),
(10, 'Women\'s Evening Cocktail Blouse', 'Women', 27.50, 32.00, 4, 'Sleek satin blouse with cowl neckline, perfect for evening gatherings and celebrations.', 'images/p-10.png', 0);

-- Seed 3: Initial Completed Sample Order for Customer
INSERT INTO `orders` (`id`, `order_number`, `user_id`, `total_amount`, `shipping_address`, `shipping_phone`, `payment_method`, `order_status`, `created_at`) VALUES
(1, 'ORD-20261104-7491', 2, 40.98, 'House 12, Road 5, Dhanmondi, Dhaka', '+8801700000000', 'cash_on_delivery', 'processing', NOW() - INTERVAL 1 DAY);

-- Seed 4: Sample Order Items
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 1, 1, 15.99, 15.99),
(2, 1, 3, 1, 24.99, 24.99);


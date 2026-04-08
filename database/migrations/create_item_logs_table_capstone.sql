-- Create item_logs table in capstone database
-- This script creates the item_logs table with the specified columns

USE `capstone`;

CREATE TABLE IF NOT EXISTS `item_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `batch_number` VARCHAR(255) NULL,
    `product_name` VARCHAR(255) NOT NULL,
    `barcode` VARCHAR(255) NULL,
    `stocks_left` INT NOT NULL DEFAULT 0,
    `stocks` INT NOT NULL DEFAULT 0,
    `date` DATE NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_batch_number` (`batch_number`),
    INDEX `idx_product_name` (`product_name`),
    INDEX `idx_barcode` (`barcode`),
    INDEX `idx_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


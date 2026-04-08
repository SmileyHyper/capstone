-- Create item_batches table
CREATE TABLE IF NOT EXISTS `item_batches` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `inventory_id` BIGINT UNSIGNED NOT NULL,
    `batch_number` VARCHAR(255) NULL,
    `expiration_date` DATE NULL,
    `quantity` INT NOT NULL DEFAULT 0,
    `remaining_quantity` INT NOT NULL DEFAULT 0,
    `manufacturing_date` DATE NULL,
    `supplier` VARCHAR(255) NULL,
    `cost_price` DECIMAL(10, 2) NULL,
    `notes` TEXT NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_inventory_id` (`inventory_id`),
    INDEX `idx_batch_number` (`batch_number`),
    INDEX `idx_expiration_date` (`expiration_date`),
    INDEX `idx_status` (`status`),
    INDEX `idx_inventory_expiration` (`inventory_id`, `expiration_date`),
    CONSTRAINT `fk_item_batches_inventory_id` 
        FOREIGN KEY (`inventory_id`) 
        REFERENCES `inventory` (`id`) 
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


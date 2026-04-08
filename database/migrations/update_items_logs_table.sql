-- =====================================================
-- Update items_logs table structure
-- Run this SQL script to update your items_logs table
-- =====================================================

-- Step 1: Add inventory_id column if it doesn't exist
SET @column_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'items_logs' 
    AND COLUMN_NAME = 'inventory_id'
);

SET @sql = IF(@column_exists = 0,
    'ALTER TABLE `items_logs` ADD COLUMN `inventory_id` BIGINT UNSIGNED NULL AFTER `item_id`',
    'SELECT "Column inventory_id already exists" AS message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Step 2: Add foreign key for inventory_id if it doesn't exist
SET @fk_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'items_logs' 
    AND CONSTRAINT_NAME = 'items_logs_inventory_id_foreign'
);

SET @sql = IF(@fk_exists = 0 AND @column_exists = 0,
    'ALTER TABLE `items_logs` ADD CONSTRAINT `items_logs_inventory_id_foreign` FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE SET NULL',
    'SELECT "Foreign key already exists or column was not added" AS message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Step 3: Update batch_number column type if needed
ALTER TABLE `items_logs` 
MODIFY COLUMN `batch_number` VARCHAR(50) NULL;

-- Step 4: Ensure action column has default value
ALTER TABLE `items_logs` 
MODIFY COLUMN `action` VARCHAR(255) NOT NULL DEFAULT 'added';

-- Step 5: Add indexes for better performance
-- Index on inventory_id and created_at for faster queries
SET @index_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'items_logs' 
    AND INDEX_NAME = 'items_logs_inventory_created_index'
);

SET @sql = IF(@index_exists = 0,
    'CREATE INDEX `items_logs_inventory_created_index` ON `items_logs` (`inventory_id`, `created_at`)',
    'SELECT "Index already exists" AS message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Index on action for filtering by action type
SET @index_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'items_logs' 
    AND INDEX_NAME = 'items_logs_action_index'
);

SET @sql = IF(@index_exists = 0,
    'CREATE INDEX `items_logs_action_index` ON `items_logs` (`action`)',
    'SELECT "Index already exists" AS message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Step 6: Verify table structure
SELECT 
    COLUMN_NAME,
    DATA_TYPE,
    IS_NULLABLE,
    COLUMN_DEFAULT,
    COLUMN_TYPE
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
AND TABLE_NAME = 'items_logs'
ORDER BY ORDINAL_POSITION;

-- =====================================================
-- Migration Complete!
-- Your items_logs table now has:
-- - inventory_id (nullable, foreign key to inventory)
-- - batch_number (VARCHAR(50), nullable)
-- - action (VARCHAR(255), default 'added')
-- - Proper indexes for performance
-- =====================================================


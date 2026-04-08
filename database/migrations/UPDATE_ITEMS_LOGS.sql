-- =====================================================
-- UPDATE items_logs TABLE - Run this SQL script
-- =====================================================
-- This script updates the items_logs table to match
-- the frontend expectations and enable automatic logging
-- =====================================================

-- 1. Add inventory_id column (if it doesn't exist)
ALTER TABLE `items_logs` 
ADD COLUMN `inventory_id` BIGINT UNSIGNED NULL AFTER `item_id`;

-- 2. Add foreign key constraint to inventory table
ALTER TABLE `items_logs`
ADD CONSTRAINT `items_logs_inventory_id_foreign` 
FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE SET NULL;

-- 3. Update batch_number column to VARCHAR(50)
ALTER TABLE `items_logs` 
MODIFY COLUMN `batch_number` VARCHAR(50) NULL;

-- 4. Update action column with default value
ALTER TABLE `items_logs` 
MODIFY COLUMN `action` VARCHAR(255) NOT NULL DEFAULT 'added';

-- 5. Add index on inventory_id and created_at (for faster queries)
CREATE INDEX `items_logs_inventory_created_index` 
ON `items_logs` (`inventory_id`, `created_at`);

-- 6. Add index on action (for filtering by action type)
CREATE INDEX `items_logs_action_index` 
ON `items_logs` (`action`);

-- =====================================================
-- VERIFICATION - Run these to check the structure
-- =====================================================

-- View table structure
DESCRIBE `items_logs`;

-- View all columns with details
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

-- View indexes
SHOW INDEX FROM `items_logs`;

-- =====================================================
-- Expected Result:
-- =====================================================
-- Columns should include:
-- - id
-- - item_id
-- - inventory_id (NEW)
-- - product_name
-- - category
-- - stocks_left
-- - expiration_date
-- - batch_number (VARCHAR(50))
-- - action (VARCHAR(255), default 'added')
-- - created_at
-- - updated_at
-- =====================================================


-- =====================================================
-- Complete SQL Migration for items_logs table
-- This script safely updates the items_logs table structure
-- =====================================================

-- Step 1: Add inventory_id column (safe check)
SET @db_name = DATABASE();
SET @table_name = 'items_logs';
SET @column_name = 'inventory_id';

SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN 'Column inventory_id already exists'
        ELSE 'Column inventory_id does not exist - will be added'
    END AS status
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = @db_name
AND TABLE_NAME = @table_name
AND COLUMN_NAME = @column_name;

-- Add inventory_id if it doesn't exist
SET @sql = CONCAT(
    'ALTER TABLE `', @table_name, '` ',
    'ADD COLUMN `', @column_name, '` BIGINT UNSIGNED NULL AFTER `item_id`'
);

-- Only execute if column doesn't exist
SET @check_sql = CONCAT(
    'SELECT COUNT(*) INTO @col_count FROM INFORMATION_SCHEMA.COLUMNS ',
    'WHERE TABLE_SCHEMA = ''', @db_name, ''' ',
    'AND TABLE_NAME = ''', @table_name, ''' ',
    'AND COLUMN_NAME = ''', @column_name, ''''
);

PREPARE check_stmt FROM @check_sql;
EXECUTE check_stmt;
DEALLOCATE PREPARE check_stmt;

-- Execute add column if needed
SET @execute_sql = CONCAT(
    'IF @col_count = 0 THEN ',
    '  PREPARE add_col FROM ''', @sql, '''; ',
    '  EXECUTE add_col; ',
    '  DEALLOCATE PREPARE add_col; ',
    'END IF'
);

-- Note: The above IF statement won't work in MySQL directly
-- Use the manual approach below instead

-- =====================================================
-- MANUAL STEPS (run these one by one):
-- =====================================================

-- 1. Add inventory_id column
ALTER TABLE `items_logs` 
ADD COLUMN `inventory_id` BIGINT UNSIGNED NULL AFTER `item_id`;

-- 2. Add foreign key (may fail if constraint already exists - that's OK)
ALTER TABLE `items_logs`
ADD CONSTRAINT `items_logs_inventory_id_foreign` 
FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE SET NULL;

-- 3. Update batch_number to VARCHAR(50)
ALTER TABLE `items_logs` 
MODIFY COLUMN `batch_number` VARCHAR(50) NULL;

-- 4. Update action column with default
ALTER TABLE `items_logs` 
MODIFY COLUMN `action` VARCHAR(255) NOT NULL DEFAULT 'added';

-- 5. Add composite index (inventory_id, created_at)
CREATE INDEX `items_logs_inventory_created_index` 
ON `items_logs` (`inventory_id`, `created_at`);

-- 6. Add index on action
CREATE INDEX `items_logs_action_index` 
ON `items_logs` (`action`);

-- =====================================================
-- VERIFICATION QUERIES
-- =====================================================

-- Check table structure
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

-- Check foreign keys
SELECT 
    CONSTRAINT_NAME,
    TABLE_NAME,
    COLUMN_NAME,
    REFERENCED_TABLE_NAME,
    REFERENCED_COLUMN_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = DATABASE()
AND TABLE_NAME = 'items_logs'
AND REFERENCED_TABLE_NAME IS NOT NULL;

-- Check indexes
SHOW INDEX FROM `items_logs`;


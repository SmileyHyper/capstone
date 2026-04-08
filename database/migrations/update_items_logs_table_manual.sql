-- =====================================================
-- Manual SQL Script for items_logs table update
-- Run each command separately if needed
-- =====================================================

-- 1. Check if inventory_id column exists
SELECT COLUMN_NAME 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'items_logs' 
AND COLUMN_NAME = 'inventory_id';

-- 2. If column doesn't exist, run this:
ALTER TABLE `items_logs` 
ADD COLUMN `inventory_id` BIGINT UNSIGNED NULL AFTER `item_id`;

-- 3. Add foreign key constraint
ALTER TABLE `items_logs`
ADD CONSTRAINT `items_logs_inventory_id_foreign` 
FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE SET NULL;

-- 4. Update batch_number column
ALTER TABLE `items_logs` 
MODIFY COLUMN `batch_number` VARCHAR(50) NULL;

-- 5. Update action column
ALTER TABLE `items_logs` 
MODIFY COLUMN `action` VARCHAR(255) NOT NULL DEFAULT 'added';

-- 6. Create index on inventory_id and created_at
CREATE INDEX `items_logs_inventory_created_index` 
ON `items_logs` (`inventory_id`, `created_at`);

-- 7. Create index on action
CREATE INDEX `items_logs_action_index` 
ON `items_logs` (`action`);

-- 8. Verify the structure
DESCRIBE `items_logs`;

-- 9. Check indexes
SHOW INDEX FROM `items_logs`;


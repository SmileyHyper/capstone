-- =====================================================
-- Simple SQL to update items_logs table structure
-- Use this if the above script has issues
-- =====================================================

-- Add inventory_id column (if not exists)
ALTER TABLE `items_logs` 
ADD COLUMN IF NOT EXISTS `inventory_id` BIGINT UNSIGNED NULL AFTER `item_id`;

-- Add foreign key constraint (if not exists)
-- Note: Remove IF NOT EXISTS if your MySQL version doesn't support it
ALTER TABLE `items_logs`
ADD CONSTRAINT `items_logs_inventory_id_foreign` 
FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE SET NULL;

-- Update batch_number column type
ALTER TABLE `items_logs` 
MODIFY COLUMN `batch_number` VARCHAR(50) NULL;

-- Update action column with default
ALTER TABLE `items_logs` 
MODIFY COLUMN `action` VARCHAR(255) NOT NULL DEFAULT 'added';

-- Add indexes
CREATE INDEX IF NOT EXISTS `items_logs_inventory_created_index` 
ON `items_logs` (`inventory_id`, `created_at`);

CREATE INDEX IF NOT EXISTS `items_logs_action_index` 
ON `items_logs` (`action`);

-- Verify structure
DESCRIBE `items_logs`;


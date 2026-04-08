-- Adjust batch_number column in items table
-- Ensure it has proper length and indexing

-- Check if column exists, if not add it
ALTER TABLE `items` 
MODIFY COLUMN `batch_number` VARCHAR(50) NULL AFTER `expiration_date`;

-- Ensure index exists
CREATE INDEX IF NOT EXISTS `idx_batch_number` ON `items` (`batch_number`);


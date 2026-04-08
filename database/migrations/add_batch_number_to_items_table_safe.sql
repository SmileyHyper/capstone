-- Safe SQL to add batch_number column to items table
-- This checks if column exists before adding

-- Check and add column if it doesn't exist
SET @dbname = DATABASE();
SET @tablename = 'items';
SET @columnname = 'batch_number';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  'SELECT 1', -- Column exists, do nothing
  CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `', @columnname, '` VARCHAR(50) NULL AFTER `expiration_date`')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add index if it doesn't exist
CREATE INDEX IF NOT EXISTS `idx_batch_number` ON `items` (`batch_number`);


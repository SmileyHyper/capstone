-- Add batch_number column to items table (if it doesn't exist)
-- First check if column exists, if not add it

-- Add the column
ALTER TABLE `items` 
ADD COLUMN `batch_number` VARCHAR(50) NULL AFTER `expiration_date`;

-- Add index for better query performance
CREATE INDEX `idx_batch_number` ON `items` (`batch_number`);

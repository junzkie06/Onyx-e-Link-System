-- Add rating column to existing contact_messages table
-- Run this script if you have an existing contact_messages table without the rating column

-- Check if rating column exists, if not add it
ALTER TABLE `contact_messages` 
ADD COLUMN `rating` varchar(10) NOT NULL DEFAULT '0' 
AFTER `message`;

-- Update existing records to have a default rating (optional)
-- UPDATE `contact_messages` SET `rating` = '3' WHERE `rating` = '0' OR `rating` IS NULL;

-- Make rating column required for new records
ALTER TABLE `contact_messages` 
MODIFY COLUMN `rating` varchar(10) NOT NULL;

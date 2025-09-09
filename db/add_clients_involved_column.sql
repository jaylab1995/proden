-- Add clients_involved column to it_assessments table for printing functionality
-- This will store a JSON array of all client names involved in the assessment

-- Add the column
ALTER TABLE `it_assessments` 
ADD COLUMN `clients_involved` TEXT DEFAULT NULL 
COMMENT 'JSON array of all client names involved in this assessment';

-- Show confirmation
SELECT 'Column clients_involved added successfully to it_assessments table' as message;

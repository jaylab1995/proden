-- Clear and recreate IT Assessment tables with inventory integration
-- Run this to reset the assessment system

-- Drop existing tables if they exist
DROP TABLE IF EXISTS `it_assessment_equipment`;
DROP TABLE IF EXISTS `it_assessments`;

-- Create new assessments table
CREATE TABLE `it_assessments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `assessment_date` date NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `office_name` varchar(255) NOT NULL,
  `office_location` varchar(255) NOT NULL,
  `assessment_type` enum('Initial','Follow-up','Periodic','Emergency') DEFAULT 'Initial',
  `overall_status` enum('Completed','In Progress','Pending','Cancelled') DEFAULT 'In Progress',
  `assessor_name` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_assessment_date` (`assessment_date`),
  KEY `idx_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create new assessment equipment table linked to inventory
CREATE TABLE `it_assessment_equipment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `assessment_id` int(11) NOT NULL,
  `inventory_equipment_id` int(11) NOT NULL,
  `assessment_findings` text DEFAULT NULL,
  `recommendations` text DEFAULT NULL,
  `status_before` enum('Serviceable','Unserviceable','For Repair','For Disposal','Missing','Under Maintenance') DEFAULT NULL,
  `status_after` enum('Serviceable','Unserviceable','For Repair','For Disposal','Missing','Under Maintenance') DEFAULT NULL,
  `priority_level` enum('Low','Medium','High','Critical') DEFAULT 'Medium',
  `estimated_cost` decimal(10,2) DEFAULT NULL,
  `completion_target` date DEFAULT NULL,
  `actual_completion` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `pdf_path` varchar(500) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_assessment_id` (`assessment_id`),
  KEY `idx_inventory_equipment_id` (`inventory_equipment_id`),
  FOREIGN KEY (`assessment_id`) REFERENCES `it_assessments` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`inventory_equipment_id`) REFERENCES `inventory_equipment` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create index for better performance
CREATE INDEX idx_assessment_equipment_combined ON it_assessment_equipment(assessment_id, inventory_equipment_id);

-- Insert sample assessment data (optional)
INSERT INTO `it_assessments` (
  `assessment_date`, `client_name`, `office_name`, `office_location`, 
  `assessment_type`, `overall_status`, `assessor_name`, `created_by`
) VALUES 
(
  '2025-08-14', 'DSWD FO5 RICTMS', 'Regional ICT Management Section', 'DSWD FO5 Main Office',
  'Periodic', 'Completed', 'Christian A. Jaquilmo', 1
),
(
  '2025-08-10', 'DSWD FO5 Admin', 'Administrative Office', 'DSWD FO5 Main Office',
  'Initial', 'In Progress', 'IT Support Team', 1
);

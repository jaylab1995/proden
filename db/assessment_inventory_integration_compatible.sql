-- Updated Assessment-Inventory Integration with Backward Compatibility
-- This maintains existing assessment interface standards while enabling inventory integration

-- Drop existing tables if they exist
DROP TABLE IF EXISTS `it_assessment_equipment`;
DROP TABLE IF EXISTS `it_assessments`;

-- Create assessments table (unchanged)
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

-- Create assessment equipment table with BOTH inventory reference AND direct fields for compatibility
CREATE TABLE `it_assessment_equipment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `assessment_id` int(11) NOT NULL,
  
  -- Inventory integration (optional - for new workflow)
  `inventory_equipment_id` int(11) DEFAULT NULL,
  
  -- Direct fields for existing interface compatibility (required)
  `category` varchar(100) NOT NULL,
  `unitName` varchar(255) NOT NULL,
  `model` varchar(255) DEFAULT NULL,
  `serialNumber` varchar(255) DEFAULT NULL,
  `propertyNumber` varchar(255) DEFAULT NULL,
  `status` enum('Serviceable','Unserviceable','For Repair','For Disposal','Missing','Under Maintenance') DEFAULT 'Serviceable',
  `assessment` text DEFAULT NULL,
  
  -- Assessment-specific fields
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
  KEY `idx_category` (`category`),
  KEY `idx_unitName` (`unitName`),
  KEY `idx_serialNumber` (`serialNumber`),
  KEY `idx_propertyNumber` (`propertyNumber`),
  
  FOREIGN KEY (`assessment_id`) REFERENCES `it_assessments` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`inventory_equipment_id`) REFERENCES `inventory_equipment` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create index for better performance
CREATE INDEX idx_assessment_equipment_combined ON it_assessment_equipment(assessment_id, inventory_equipment_id);

-- Create triggers to auto-populate direct fields from inventory when inventory_equipment_id is set
-- Note: Execute these triggers one at a time in phpMyAdmin or MySQL Workbench

-- Trigger for INSERT operations
DROP TRIGGER IF EXISTS sync_equipment_from_inventory;
CREATE TRIGGER sync_equipment_from_inventory
BEFORE INSERT ON it_assessment_equipment
FOR EACH ROW
BEGIN
    DECLARE v_equipment_type VARCHAR(100);
    DECLARE v_brand VARCHAR(100);
    DECLARE v_model VARCHAR(255);
    DECLARE v_serial_number VARCHAR(255);
    DECLARE v_property_number VARCHAR(255);
    DECLARE v_status VARCHAR(50);
    
    -- If inventory_equipment_id is provided, sync the direct fields from inventory
    IF NEW.inventory_equipment_id IS NOT NULL THEN
        SELECT 
            COALESCE(equipment_type, 'N/A'),
            COALESCE(brand, ''),
            COALESCE(model, ''),
            COALESCE(serial_number, 'N/A'),
            COALESCE(property_number, 'N/A'),
            COALESCE(status, 'Serviceable')
        INTO 
            v_equipment_type,
            v_brand,
            v_model,
            v_serial_number,
            v_property_number,
            v_status
        FROM inventory_equipment 
        WHERE id = NEW.inventory_equipment_id;
        
        -- Set the direct fields
        SET NEW.category = v_equipment_type;
        SET NEW.unitName = CASE 
            WHEN v_brand != '' AND v_model != '' THEN CONCAT(v_brand, ' ', v_model)
            WHEN v_brand != '' THEN v_brand
            WHEN v_model != '' THEN v_model
            ELSE 'N/A'
        END;
        SET NEW.model = v_model;
        SET NEW.serialNumber = v_serial_number;
        SET NEW.propertyNumber = v_property_number;
        SET NEW.status = v_status;
    END IF;
END;

-- Trigger for UPDATE operations
DROP TRIGGER IF EXISTS sync_equipment_from_inventory_update;
CREATE TRIGGER sync_equipment_from_inventory_update
BEFORE UPDATE ON it_assessment_equipment
FOR EACH ROW
BEGIN
    DECLARE v_equipment_type VARCHAR(100);
    DECLARE v_brand VARCHAR(100);
    DECLARE v_model VARCHAR(255);
    DECLARE v_serial_number VARCHAR(255);
    DECLARE v_property_number VARCHAR(255);
    DECLARE v_status VARCHAR(50);
    
    -- If inventory_equipment_id is changed, sync the direct fields from inventory
    IF NEW.inventory_equipment_id IS NOT NULL AND (OLD.inventory_equipment_id IS NULL OR NEW.inventory_equipment_id != OLD.inventory_equipment_id) THEN
        SELECT 
            COALESCE(equipment_type, 'N/A'),
            COALESCE(brand, ''),
            COALESCE(model, ''),
            COALESCE(serial_number, 'N/A'),
            COALESCE(property_number, 'N/A'),
            COALESCE(status, 'Serviceable')
        INTO 
            v_equipment_type,
            v_brand,
            v_model,
            v_serial_number,
            v_property_number,
            v_status
        FROM inventory_equipment 
        WHERE id = NEW.inventory_equipment_id;
        
        -- Set the direct fields
        SET NEW.category = v_equipment_type;
        SET NEW.unitName = CASE 
            WHEN v_brand != '' AND v_model != '' THEN CONCAT(v_brand, ' ', v_model)
            WHEN v_brand != '' THEN v_brand
            WHEN v_model != '' THEN v_model
            ELSE 'N/A'
        END;
        SET NEW.model = v_model;
        SET NEW.serialNumber = v_serial_number;
        SET NEW.propertyNumber = v_property_number;
        SET NEW.status = v_status;
    END IF;
END;

-- Insert sample assessment data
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

-- Insert sample assessment equipment (demonstrating both legacy and integrated approaches)
-- Legacy approach (direct field entry - maintains existing interface compatibility)
INSERT INTO `it_assessment_equipment` (
  `assessment_id`, `category`, `unitName`, `model`, `serialNumber`, `propertyNumber`, 
  `status`, `assessment`, `assessment_findings`, `recommendations`
) VALUES 
(
  1, 'Desktop Computer', 'Dell OptiPlex 7090', 'OptiPlex 7090', 'DLL001234567', '2023-PC-001',
  'Serviceable', 'All hardware components functioning properly. System performance is optimal.',
  'Hardware diagnostics passed. All components within normal operating parameters.',
  'Continue regular maintenance schedule. Monitor system performance monthly.'
),
(
  1, 'Monitor', 'Dell 24" LED Monitor', 'P2414H', 'DLL987654321', '2023-MON-001',
  'Serviceable', 'Display quality excellent. No dead pixels or color distortion.',
  'Display tests passed. Brightness and contrast within specifications.',
  'Clean screen regularly. Check cable connections quarterly.'
);

-- Integrated approach (using inventory reference - new workflow)
-- This will auto-populate the direct fields from inventory via triggers
INSERT INTO `it_assessment_equipment` (
  `assessment_id`, `inventory_equipment_id`, 
  `assessment`, `assessment_findings`, `recommendations`
) VALUES 
(
  2, 1, -- References the first item in inventory_equipment table
  'Network connectivity stable. All software up to date.',
  'System running optimally. Latest security patches applied.',
  'Schedule monthly security updates. Backup system files weekly.'
);

-- Create a view for easy querying that combines both approaches
CREATE VIEW `assessment_equipment_view` AS
SELECT 
    ae.id,
    ae.assessment_id,
    ae.inventory_equipment_id,
    ae.category,
    ae.unitName,
    ae.model,
    ae.serialNumber,
    ae.propertyNumber,
    ae.status,
    ae.assessment,
    ae.assessment_findings,
    ae.recommendations,
    ae.priority_level,
    ae.estimated_cost,
    ae.image_path,
    ae.pdf_path,
    ae.created_at,
    -- Add inventory details if linked
    ie.brand as inventory_brand,
    ie.equipment_type as inventory_equipment_type,
    ie.employee_name as inventory_employee_name,
    ie.site_name as inventory_site_name,
    ie.division as inventory_division
FROM it_assessment_equipment ae
LEFT JOIN inventory_equipment ie ON ae.inventory_equipment_id = ie.id;

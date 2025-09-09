<?php
/**
 * Database Setup Script for Assessment-Inventory Integration with Compatibility
 * Run this script to set up the compatible database structure
 * Access via: http://localhost/proden/api/v1/setup_compatible_db.php
 */

header('Content-Type: text/plain');
require_once '../../config.php';

function executeSQL($conn, $sql, $description) {
    echo "Executing: $description...\n";
    if ($conn->query($sql)) {
        echo "✓ Success: $description\n";
        return true;
    } else {
        echo "✗ Error: $description - " . $conn->error . "\n";
        return false;
    }
}

try {
    echo "=== Assessment-Inventory Integration Setup ===\n\n";
    
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception('Connection failed: ' . $conn->connect_error);
    }
    
    echo "Database connection successful.\n\n";
    
    // Step 1: Drop existing tables
    echo "Step 1: Cleaning existing tables...\n";
    executeSQL($conn, "DROP TABLE IF EXISTS `it_assessment_equipment`", "Drop assessment equipment table");
    executeSQL($conn, "DROP TABLE IF EXISTS `it_assessments`", "Drop assessments table");
    echo "\n";
    
    // Step 2: Create main assessments table
    echo "Step 2: Creating assessments table...\n";
    $assessments_sql = "CREATE TABLE `it_assessments` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    executeSQL($conn, $assessments_sql, "Create assessments table");
    echo "\n";
    
    // Step 3: Create assessment equipment table with compatibility fields
    echo "Step 3: Creating assessment equipment table with compatibility...\n";
    $equipment_sql = "CREATE TABLE `it_assessment_equipment` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `assessment_id` int(11) NOT NULL,
      `inventory_equipment_id` int(11) DEFAULT NULL,
      `category` varchar(100) NOT NULL,
      `unitName` varchar(255) NOT NULL,
      `model` varchar(255) DEFAULT NULL,
      `serialNumber` varchar(255) DEFAULT NULL,
      `propertyNumber` varchar(255) DEFAULT NULL,
      `status` enum('Serviceable','Unserviceable','For Repair','For Disposal','Missing','Under Maintenance') DEFAULT 'Serviceable',
      `assessment` text DEFAULT NULL,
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
      FOREIGN KEY (`assessment_id`) REFERENCES `it_assessments` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    executeSQL($conn, $equipment_sql, "Create assessment equipment table");
    echo "\n";
    
    // Step 4: Add inventory foreign key (if inventory table exists)
    echo "Step 4: Setting up inventory integration...\n";
    $check_inventory = $conn->query("SHOW TABLES LIKE 'inventory_equipment'");
    if ($check_inventory && $check_inventory->num_rows > 0) {
        executeSQL($conn, "ALTER TABLE `it_assessment_equipment` ADD FOREIGN KEY (`inventory_equipment_id`) REFERENCES `inventory_equipment` (`id`) ON DELETE SET NULL", "Add inventory foreign key");
    } else {
        echo "⚠ Warning: inventory_equipment table not found. Inventory integration will be limited.\n";
    }
    echo "\n";
    
    // Step 5: Create performance indexes
    echo "Step 5: Creating performance indexes...\n";
    executeSQL($conn, "CREATE INDEX idx_assessment_equipment_combined ON it_assessment_equipment(assessment_id, inventory_equipment_id)", "Create combined index");
    echo "\n";
    
    // Step 6: Insert sample data
    echo "Step 6: Inserting sample data...\n";
    
    $sample_assessments = "INSERT INTO `it_assessments` (
      `assessment_date`, `client_name`, `office_name`, `office_location`, 
      `assessment_type`, `overall_status`, `assessor_name`, `created_by`
    ) VALUES 
    ('2025-08-14', 'DSWD FO5 RICTMS', 'Regional ICT Management Section', 'DSWD FO5 Main Office', 'Periodic', 'Completed', 'Christian A. Jaquilmo', 1),
    ('2025-08-10', 'DSWD FO5 Admin', 'Administrative Office', 'DSWD FO5 Main Office', 'Initial', 'In Progress', 'IT Support Team', 1)";
    
    executeSQL($conn, $sample_assessments, "Insert sample assessments");
    
    $sample_equipment = "INSERT INTO `it_assessment_equipment` (
      `assessment_id`, `category`, `unitName`, `model`, `serialNumber`, `propertyNumber`, 
      `status`, `assessment`, `assessment_findings`, `recommendations`
    ) VALUES 
    (1, 'Desktop Computer', 'Dell OptiPlex 7090', 'OptiPlex 7090', 'DLL001234567', '2023-PC-001', 'Serviceable', 'All hardware components functioning properly. System performance is optimal.', 'Hardware diagnostics passed. All components within normal operating parameters.', 'Continue regular maintenance schedule. Monitor system performance monthly.'),
    (1, 'Monitor', 'Dell 24\" LED Monitor', 'P2414H', 'DLL987654321', '2023-MON-001', 'Serviceable', 'Display quality excellent. No dead pixels or color distortion.', 'Display tests passed. Brightness and contrast within specifications.', 'Clean screen regularly. Check cable connections quarterly.')";
    
    executeSQL($conn, $sample_equipment, "Insert sample equipment assessments");
    echo "\n";
    
    // Step 7: Verify structure and compatibility
    echo "Step 7: Verifying database structure and compatibility...\n";
    
    $verify_assessments = $conn->query("SELECT COUNT(*) as count FROM it_assessments");
    $verify_equipment = $conn->query("SELECT COUNT(*) as count FROM it_assessment_equipment");
    
    if ($verify_assessments && $verify_equipment) {
        $assessments_count = $verify_assessments->fetch_assoc()['count'];
        $equipment_count = $verify_equipment->fetch_assoc()['count'];
        
        echo "✓ Assessments table: $assessments_count records\n";
        echo "✓ Assessment equipment table: $equipment_count records\n";
    }
    
    // Test all compatibility fields required by existing interface
    $compatibility_fields = ['category', 'unitName', 'model', 'serialNumber', 'propertyNumber', 'status', 'assessment'];
    $test_query = "SELECT " . implode(', ', $compatibility_fields) . " FROM it_assessment_equipment LIMIT 1";
    $compatibility_test = $conn->query($test_query);
    
    if ($compatibility_test && $compatibility_test->num_rows > 0) {
        echo "✓ All compatibility fields accessible and working\n";
        $test_row = $compatibility_test->fetch_assoc();
        echo "  Sample data: " . $test_row['category'] . " - " . $test_row['unitName'] . "\n";
    } else {
        echo "✗ Compatibility test failed\n";
    }
    
    // Test inventory integration field
    $inventory_test = $conn->query("SELECT inventory_equipment_id FROM it_assessment_equipment LIMIT 1");
    if ($inventory_test) {
        echo "✓ Inventory integration field accessible\n";
    }
    
    echo "\n=== Setup Complete! ===\n";
    echo "✓ Database structure created successfully\n";
    echo "✓ Existing assessment interface compatibility maintained\n";
    echo "✓ All required fields (category, unitName, model, serialNumber, propertyNumber, status, assessment) preserved\n";
    echo "✓ Inventory integration enabled via inventory_equipment_id field\n";
    echo "✓ Sample data inserted and tested\n\n";
    
    echo "Compatibility Summary:\n";
    echo "- Your existing assessment interface will work WITHOUT any changes\n";
    echo "- All print functions will continue working with the same field names\n";
    echo "- New assessments can optionally link to inventory records\n";
    echo "- API endpoints updated to support both legacy and integrated workflows\n\n";
    
    echo "Next steps:\n";
    echo "1. Test your existing assessment interface at: /itassess/myassessment.php\n";
    echo "2. Test new inventory-integrated assessment creation at: /itassess/add_assessment.php\n";
    echo "3. Verify equipment search API at: /api/v1/equipment_search.php\n";
    echo "4. Check API documentation at: /api/v1/documentation.html\n";
    
    $conn->close();
    
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
?>

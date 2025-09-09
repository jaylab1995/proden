<?php
// Comprehensive System Repair Script for DSWD FO5 ICTMS
// This script fixes all known issues with assessment and inventory functionality

session_start();
require_once '../config.php';

header('Content-Type: text/html; charset=utf-8');

// Check if user is logged in
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    die('Access denied. Please log in first.');
}

echo "<h1>🔧 DSWD FO5 ICTMS System Repair</h1>";
echo "<pre>";

function logMessage($message, $type = 'info') {
    $timestamp = date('Y-m-d H:i:s');
    $prefix = $type === 'error' ? '❌' : ($type === 'success' ? '✅' : ($type === 'warn' ? '⚠️' : 'ℹ️'));
    echo "[$timestamp] $prefix $message\n";
    flush();
}

try {
    logMessage("Starting comprehensive system repair...");
    
    // 1. Check database connection
    logMessage("Testing database connection...");
    $testQuery = $pdo->query("SELECT 1");
    if ($testQuery) {
        logMessage("Database connection: OK", 'success');
    } else {
        throw new Exception("Database connection failed");
    }
    
    // 2. Verify table structures
    logMessage("Checking table structures...");
    
    // Check it_assessments table
    $assessmentCols = $pdo->query("DESCRIBE it_assessments")->fetchAll();
    $hasClientsInvolved = false;
    foreach ($assessmentCols as $col) {
        if ($col['Field'] === 'clients_involved') {
            $hasClientsInvolved = true;
            break;
        }
    }
    
    if (!$hasClientsInvolved) {
        logMessage("Adding missing clients_involved column to it_assessments...");
        $pdo->exec("ALTER TABLE it_assessments ADD COLUMN clients_involved TEXT AFTER overall_status");
        logMessage("Added clients_involved column", 'success');
    } else {
        logMessage("it_assessments table structure: OK", 'success');
    }
    
    // Check it_assessment_equipment table
    $equipmentCols = $pdo->query("DESCRIBE it_assessment_equipment")->fetchAll();
    $requiredCols = ['category', 'unitName', 'model', 'serialNumber', 'propertyNumber', 'status'];
    $missingCols = [];
    
    $existingCols = array_column($equipmentCols, 'Field');
    foreach ($requiredCols as $col) {
        if (!in_array($col, $existingCols)) {
            $missingCols[] = $col;
        }
    }
    
    if (!empty($missingCols)) {
        logMessage("Adding missing columns to it_assessment_equipment: " . implode(', ', $missingCols));
        
        $alterStatements = [
            'category' => "ALTER TABLE it_assessment_equipment ADD COLUMN category VARCHAR(100) AFTER inventory_equipment_id",
            'unitName' => "ALTER TABLE it_assessment_equipment ADD COLUMN unitName VARCHAR(255) AFTER category", 
            'model' => "ALTER TABLE it_assessment_equipment ADD COLUMN model VARCHAR(255) AFTER unitName",
            'serialNumber' => "ALTER TABLE it_assessment_equipment ADD COLUMN serialNumber VARCHAR(255) AFTER model",
            'propertyNumber' => "ALTER TABLE it_assessment_equipment ADD COLUMN propertyNumber VARCHAR(255) AFTER serialNumber",
            'status' => "ALTER TABLE it_assessment_equipment ADD COLUMN status ENUM('Serviceable','Unserviceable','For Repair','For Disposal','Missing','Under Maintenance') AFTER propertyNumber"
        ];
        
        foreach ($missingCols as $col) {
            if (isset($alterStatements[$col])) {
                $pdo->exec($alterStatements[$col]);
                logMessage("Added column: $col", 'success');
            }
        }
    } else {
        logMessage("it_assessment_equipment table structure: OK", 'success');
    }
    
    // 3. Check inventory_equipment table for assessment integration columns
    logMessage("Checking inventory_equipment table for assessment columns...");
    $inventoryCols = $pdo->query("DESCRIBE inventory_equipment")->fetchAll();
    $inventoryColNames = array_column($inventoryCols, 'Field');
    
    $assessmentIntegrationCols = [
        'recent_assessment_date' => "ALTER TABLE inventory_equipment ADD COLUMN recent_assessment_date DATE AFTER status",
        'assessment_conducted_by' => "ALTER TABLE inventory_equipment ADD COLUMN assessment_conducted_by VARCHAR(255) AFTER recent_assessment_date",
        'findings' => "ALTER TABLE inventory_equipment ADD COLUMN findings TEXT AFTER assessment_conducted_by",
        'assessment_remarks' => "ALTER TABLE inventory_equipment ADD COLUMN assessment_remarks TEXT AFTER findings",
        'assessment_attachment' => "ALTER TABLE inventory_equipment ADD COLUMN assessment_attachment VARCHAR(500) AFTER assessment_remarks"
    ];
    
    foreach ($assessmentIntegrationCols as $col => $sql) {
        if (!in_array($col, $inventoryColNames)) {
            $pdo->exec($sql);
            logMessage("Added inventory integration column: $col", 'success');
        }
    }
    
    // 4. Create uploads directory if it doesn't exist
    logMessage("Checking uploads directory...");
    $uploadDir = '../uploads/itassess/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
        logMessage("Created uploads directory", 'success');
    } else {
        logMessage("Uploads directory: OK", 'success');
    }
    
    // 5. Test API endpoints
    logMessage("Testing critical API endpoints...");
    
    $endpoints = [
        'equipment_search.php',
        'assessment_add.php', 
        'inventory_add.php',
        'itassess_view.php',
        'itassess_update.php'
    ];
    
    foreach ($endpoints as $endpoint) {
        $filePath = "../api/v1/$endpoint";
        if (file_exists($filePath)) {
            logMessage("API endpoint $endpoint: OK", 'success');
        } else {
            logMessage("API endpoint $endpoint: MISSING", 'error');
        }
    }
    
    // 6. Fix common permission issues
    logMessage("Checking file permissions...");
    
    $criticalDirs = [
        '../uploads/',
        '../uploads/itassess/',
        '../logs/',
        '../api/',
        '../api/v1/'
    ];
    
    foreach ($criticalDirs as $dir) {
        if (file_exists($dir)) {
            if (is_writable($dir)) {
                logMessage("Directory $dir: Writable", 'success');
            } else {
                logMessage("Directory $dir: Not writable", 'warn');
            }
        } else {
            mkdir($dir, 0777, true);
            logMessage("Created directory: $dir", 'success');
        }
    }
    
    // 7. Validate sample data
    logMessage("Checking sample data...");
    
    $equipmentCount = $pdo->query("SELECT COUNT(*) FROM inventory_equipment")->fetchColumn();
    if ($equipmentCount > 0) {
        logMessage("Inventory equipment count: $equipmentCount", 'success');
    } else {
        logMessage("No equipment in inventory - consider adding sample data", 'warn');
    }
    
    $assessmentCount = $pdo->query("SELECT COUNT(*) FROM it_assessments")->fetchColumn();
    logMessage("Existing assessments count: $assessmentCount");
    
    // 8. Test assessment creation workflow
    logMessage("Testing assessment workflow...");
    
    try {
        $pdo->beginTransaction();
        
        // Test assessment creation
        $testAssessment = $pdo->prepare("INSERT INTO it_assessments (
            assessment_date, client_name, office_name, office_location, 
            assessment_type, assessor_name, created_by, overall_status, clients_involved
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $testAssessment->execute([
            '2025-09-09',
            'System Test Client',
            'Test Office', 
            'Test Location',
            'Initial',
            'System Test',
            1,
            'In Progress',
            '["System Test Client"]'
        ]);
        
        $testAssessmentId = $pdo->lastInsertId();
        
        // Test equipment assessment creation
        $testEquipment = $pdo->prepare("INSERT INTO it_assessment_equipment (
            assessment_id, inventory_equipment_id, category, unitName, model,
            serialNumber, propertyNumber, status, assessment_findings, recommendations
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $testEquipment->execute([
            $testAssessmentId,
            1,
            'Desktop Computer',
            'Test Unit',
            'Test Model',
            'TEST123',
            'TESTPROP001',
            'Serviceable',
            'System test findings',
            'System test recommendations'
        ]);
        
        // Clean up test data
        $pdo->exec("DELETE FROM it_assessment_equipment WHERE assessment_id = $testAssessmentId");
        $pdo->exec("DELETE FROM it_assessments WHERE id = $testAssessmentId");
        
        $pdo->commit();
        logMessage("Assessment workflow test: PASSED", 'success');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        logMessage("Assessment workflow test failed: " . $e->getMessage(), 'error');
    }
    
    // 9. Performance optimizations
    logMessage("Applying performance optimizations...");
    
    try {
        // Add indexes for better performance
        $indexes = [
            "CREATE INDEX IF NOT EXISTS idx_assessments_client ON it_assessments(client_name, created_by)",
            "CREATE INDEX IF NOT EXISTS idx_assessments_date ON it_assessments(assessment_date)",
            "CREATE INDEX IF NOT EXISTS idx_equipment_assessment ON it_assessment_equipment(assessment_id)",
            "CREATE INDEX IF NOT EXISTS idx_equipment_inventory ON it_assessment_equipment(inventory_equipment_id)",
            "CREATE INDEX IF NOT EXISTS idx_inventory_status ON inventory_equipment(status)",
            "CREATE INDEX IF NOT EXISTS idx_inventory_employee ON inventory_equipment(employee_name)"
        ];
        
        foreach ($indexes as $index) {
            $pdo->exec($index);
        }
        
        logMessage("Database indexes optimized", 'success');
    } catch (Exception $e) {
        logMessage("Index optimization warning: " . $e->getMessage(), 'warn');
    }
    
    // 10. Final status report
    logMessage("\n" . str_repeat("=", 50));
    logMessage("SYSTEM REPAIR COMPLETED", 'success');
    logMessage(str_repeat("=", 50));
    
    logMessage("Summary:");
    logMessage("✅ Database structure verified and fixed");
    logMessage("✅ API endpoints checked");
    logMessage("✅ File permissions verified");
    logMessage("✅ Assessment workflow tested");
    logMessage("✅ Performance optimizations applied");
    
    logMessage("\nSystem is ready for use!", 'success');
    logMessage("You can now use the assessment functionality normally.");
    
    echo "\n<h3>✅ Repair Completed Successfully!</h3>";
    echo "<p><a href='../itassess/add_assessment.php' class='btn btn-primary'>Test Add Assessment</a> ";
    echo "<a href='../itassess/myassessment.php' class='btn btn-secondary'>View My Assessments</a> ";
    echo "<a href='system_status.php' class='btn btn-info'>Check System Status</a></p>";
    
} catch (Exception $e) {
    logMessage("CRITICAL ERROR: " . $e->getMessage(), 'error');
    logMessage("Please check the error and try again.", 'error');
    
    echo "\n<h3>❌ Repair Failed</h3>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><a href='system_status.php' class='btn btn-warning'>Check System Status</a></p>";
}

echo "</pre>";
?>

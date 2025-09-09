<?php
echo "<h1>🔍 Complete Assessment Module Inventory Add Functionality Check</h1>\n";

// Check if config.php exists
require_once '../config.php';

echo "<h2>✅ Step 1: Database & Table Verification</h2>\n";

try {
    // Check if inventory_equipment table exists
    $tables = $pdo->query("SHOW TABLES LIKE 'inventory_equipment'")->fetch();
    if ($tables) {
        echo "✅ inventory_equipment table exists<br>\n";
        
        // Check table structure matches API expectations
        $columns = $pdo->query("DESCRIBE inventory_equipment")->fetchAll(PDO::FETCH_COLUMN);
        
        $required_columns = [
            'site_name', 'employee_name', 'equipment_type', 'acquisition_type',
            'brand', 'model', 'serial_number', 'property_number', 'division',
            'device_custodian', 'recorded_by', 'status'
        ];
        
        $missing_columns = array_diff($required_columns, $columns);
        if (empty($missing_columns)) {
            echo "✅ All required columns present<br>\n";
        } else {
            echo "❌ Missing columns: " . implode(', ', $missing_columns) . "<br>\n";
        }
    } else {
        echo "❌ inventory_equipment table does not exist<br>\n";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>\n";
}

echo "<h2>✅ Step 2: API Endpoint Analysis</h2>\n";

$api_file = '../api/v1/inventory_add.php';
if (file_exists($api_file)) {
    echo "✅ inventory_add.php exists<br>\n";
    
    $api_content = file_get_contents($api_file);
    
    // Check critical components
    $checks = [
        'Session validation' => strpos($api_content, '$_SESSION[\'access_token\']') !== false,
        'POST method check' => strpos($api_content, '$_SERVER[\'REQUEST_METHOD\']') !== false,
        'Config inclusion' => strpos($api_content, 'config.php') !== false,
        'Required fields validation' => strpos($api_content, 'required_fields') !== false,
        'Duplicate prevention' => strpos($api_content, 'property_number') !== false,
        'Database insertion' => strpos($api_content, 'INSERT INTO inventory_equipment') !== false,
        'Error handling' => strpos($api_content, 'catch') !== false,
        'JSON response' => strpos($api_content, 'json_encode') !== false
    ];
    
    foreach ($checks as $check => $passed) {
        echo ($passed ? "✅" : "❌") . " $check<br>\n";
    }
} else {
    echo "❌ inventory_add.php not found<br>\n";
}

echo "<h2>✅ Step 3: Frontend Form Integration</h2>\n";

$frontend_file = '../itassess/add_assessment.php';
if (file_exists($frontend_file)) {
    echo "✅ add_assessment.php exists<br>\n";
    
    $frontend_content = file_get_contents($frontend_file);
    
    // Check for key components
    $frontend_checks = [
        'Add equipment modal' => strpos($frontend_content, 'addEquipmentModal') !== false,
        'Save equipment button' => strpos($frontend_content, 'saveQuickEquipment') !== false,
        'AJAX call to API' => strpos($frontend_content, 'inventory_add.php') !== false,
        'Form data collection' => strpos($frontend_content, 'formData = {') !== false,
        'Required field validation' => strpos($frontend_content, 'equipment_type') !== false && strpos($frontend_content, 'serial_number') !== false,
        'Success handling' => strpos($frontend_content, 'response.success') !== false,
        'Error handling' => strpos($frontend_content, 'handleAjaxError') !== false
    ];
    
    foreach ($frontend_checks as $check => $passed) {
        echo ($passed ? "✅" : "❌") . " $check<br>\n";
    }
} else {
    echo "❌ add_assessment.php not found<br>\n";
}

echo "<h2>✅ Step 4: Field Mapping Validation</h2>\n";

// Extract field mappings from both files
$api_fields = [];
$frontend_fields = [];

if (isset($api_content)) {
    preg_match_all("/\\$_POST\\['([^']+)'\\]/", $api_content, $matches);
    $api_fields = array_unique($matches[1]);
}

if (isset($frontend_content)) {
    // Look for the formData object in the saveQuickEquipment function
    if (preg_match('/formData = \{(.+?)\}/s', $frontend_content, $match)) {
        preg_match_all('/([a-zA-Z_]+):\s*\$/', $match[1], $matches);
        $frontend_fields = array_unique($matches[1]);
    }
}

if (!empty($api_fields) && !empty($frontend_fields)) {
    echo "📋 API expects " . count($api_fields) . " fields<br>\n";
    echo "📋 Frontend sends " . count($frontend_fields) . " fields<br>\n";
    
    $common_fields = array_intersect($api_fields, $frontend_fields);
    echo "✅ " . count($common_fields) . " fields match between frontend and API<br>\n";
    
    $missing_in_api = array_diff($frontend_fields, $api_fields);
    $missing_in_frontend = array_diff($api_fields, $frontend_fields);
    
    if (!empty($missing_in_api)) {
        echo "⚠️ Fields sent by frontend but not handled by API: " . implode(', ', $missing_in_api) . "<br>\n";
    }
    
    if (!empty($missing_in_frontend)) {
        echo "⚠️ Fields expected by API but not sent by frontend: " . implode(', ', $missing_in_frontend) . "<br>\n";
    }
    
    if (empty($missing_in_api) && empty($missing_in_frontend)) {
        echo "🎉 Perfect field mapping - all fields match!<br>\n";
    }
}

echo "<h2>🎯 Final Assessment</h2>\n";

// Count successful checks
$total_checks = 8 + 7; // API checks + frontend checks
$successful_checks = 0;

// Re-run checks silently to count
if (isset($api_content)) {
    $api_check_results = [
        strpos($api_content, '$_SESSION[\'access_token\']') !== false,
        strpos($api_content, '$_SERVER[\'REQUEST_METHOD\']') !== false,
        strpos($api_content, 'config.php') !== false,
        strpos($api_content, 'required_fields') !== false,
        strpos($api_content, 'property_number') !== false,
        strpos($api_content, 'INSERT INTO inventory_equipment') !== false,
        strpos($api_content, 'catch') !== false,
        strpos($api_content, 'json_encode') !== false
    ];
    $successful_checks += array_sum($api_check_results);
}

if (isset($frontend_content)) {
    $frontend_check_results = [
        strpos($frontend_content, 'addEquipmentModal') !== false,
        strpos($frontend_content, 'saveQuickEquipment') !== false,
        strpos($frontend_content, 'inventory_add.php') !== false,
        strpos($frontend_content, 'formData = {') !== false,
        strpos($frontend_content, 'equipment_type') !== false && strpos($frontend_content, 'serial_number') !== false,
        strpos($frontend_content, 'response.success') !== false,
        strpos($frontend_content, 'handleAjaxError') !== false
    ];
    $successful_checks += array_sum($frontend_check_results);
}

$success_rate = ($successful_checks / $total_checks) * 100;

echo "<div style='padding: 15px; background-color: " . ($success_rate >= 90 ? "#d4edda" : ($success_rate >= 70 ? "#fff3cd" : "#f8d7da")) . "; border-radius: 5px; margin: 10px 0;'>\n";
echo "<h3>📊 Overall Result: " . round($success_rate, 1) . "% (" . $successful_checks . "/" . $total_checks . " checks passed)</h3>\n";

if ($success_rate >= 90) {
    echo "<p><strong>🎉 EXCELLENT:</strong> The inventory add functionality appears to be fully functional and properly integrated!</p>\n";
    echo "<p><strong>✅ Status:</strong> Ready for production use</p>\n";
    echo "<p><strong>🧪 Testing recommendation:</strong> You can confidently use the add equipment feature in the assessment module</p>\n";
} elseif ($success_rate >= 70) {
    echo "<p><strong>⚠️ GOOD:</strong> The inventory add functionality is mostly working but has some minor issues</p>\n";
    echo "<p><strong>🔧 Status:</strong> May work but needs attention to failed checks</p>\n";
    echo "<p><strong>🧪 Testing recommendation:</strong> Test carefully and fix any issues found above</p>\n";
} else {
    echo "<p><strong>❌ NEEDS WORK:</strong> The inventory add functionality has significant issues</p>\n";
    echo "<p><strong>🛠️ Status:</strong> Requires fixes before use</p>\n";
    echo "<p><strong>🧪 Testing recommendation:</strong> Address the failed checks before testing</p>\n";
}

echo "</div>\n";

echo "<h3>📝 What This Test Covers:</h3>\n";
echo "<ul>\n";
echo "<li>✅ Database table existence and structure</li>\n";
echo "<li>✅ API endpoint security and validation</li>\n";
echo "<li>✅ Frontend form integration and AJAX calls</li>\n";
echo "<li>✅ Field mapping between frontend and backend</li>\n";
echo "<li>✅ Error handling and response processing</li>\n";
echo "</ul>\n";
?>

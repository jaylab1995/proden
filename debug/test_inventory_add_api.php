<?php
// Test script to verify inventory_add.php API functionality
session_start();

// Set up test session (simulating logged-in user)
$_SESSION['access_token'] = 'test_token';

// Test data
$test_data = [
    'site_name' => 'DSWD Field Office V (Rawis)',
    'employee_name' => 'Test Employee',
    'ad_user' => 'testuser',
    'position' => 'Test Position',
    'program_section' => 'Test Section',
    'computer_hostname' => 'TEST-PC-001',
    'equipment_type' => 'Desktop Computer',
    'acquisition_type' => 'Procurement',
    'operating_system' => 'Windows 11 Pro',
    'administration_type' => 'Standard User',
    'with_xdr' => 0,
    'device_custodian' => 'Test Custodian',
    'remarks' => 'Test equipment added via assessment module',
    'date_acquisition' => '2025-01-01',
    'serial_number' => 'TEST-SN-' . time(),
    'lan_mac_address' => '00:1B:44:11:3A:B7',
    'wireless_mac_address' => '00:1B:44:11:3A:B8',
    'with_naming_convention' => 1,
    'os_update' => 1,
    'property_number' => 'TEST-PROP-' . time(),
    'division' => 'RICTMS',
    'brand' => 'Test Brand',
    'model' => 'Test Model',
    'domain_name' => 'dswd5.local',
    'processor' => 'Intel Core i7-11700',
    'ram_gb' => 16,
    'office_product_key' => 'TEST-KEY-12345',
    'office_email_account' => 'test@dswd5.com',
    'endpoint_security' => 'Windows Defender',
    'os_product_key' => 'WIN-KEY-12345',
    'recorded_by' => 'Test User',
    'recent_assessment_date' => '2025-09-09',
    'assessment_conducted_by' => 'Test Assessor',
    'status' => 'Serviceable',
    'findings' => 'Test findings for assessment module',
    'assessment_attachment' => '',
    'assessment_remarks' => 'Test remarks'
];

echo "<h2>🧪 Testing Inventory Add API</h2>\n";
echo "<h3>📋 Test Data:</h3>\n";
echo "<pre>" . print_r($test_data, true) . "</pre>\n";

// Simulate POST request to inventory_add.php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = $test_data;

// Capture output
ob_start();
try {
    include '../api/v1/inventory_add.php';
    $output = ob_get_clean();
    
    echo "<h3>✅ API Response:</h3>\n";
    echo "<pre>$output</pre>\n";
    
    $response = json_decode($output, true);
    if ($response && $response['success']) {
        echo "<h3>🎉 SUCCESS!</h3>\n";
        echo "<p>✅ Equipment added successfully with ID: " . ($response['equipment_id'] ?? 'Unknown') . "</p>\n";
        echo "<p>✅ Property Number: " . $test_data['property_number'] . "</p>\n";
        echo "<p>✅ Serial Number: " . $test_data['serial_number'] . "</p>\n";
        
        // Test if we can retrieve the added equipment
        require_once '../config.php';
        $checkQuery = "SELECT * FROM inventory_equipment WHERE property_number = ?";
        $checkStmt = $pdo->prepare($checkQuery);
        $checkStmt->execute([$test_data['property_number']]);
        $equipment = $checkStmt->fetch();
        
        if ($equipment) {
            echo "<h3>🔍 Database Verification:</h3>\n";
            echo "<p>✅ Equipment found in database</p>\n";
            echo "<p>📄 Database ID: " . $equipment['id'] . "</p>\n";
            echo "<p>📄 Equipment Type: " . $equipment['equipment_type'] . "</p>\n";
            echo "<p>📄 Status: " . $equipment['status'] . "</p>\n";
            echo "<p>📄 Created At: " . $equipment['created_at'] . "</p>\n";
        } else {
            echo "<p>❌ Equipment not found in database after insertion</p>\n";
        }
        
    } else {
        echo "<h3>❌ FAILED!</h3>\n";
        echo "<p>Error: " . ($response['message'] ?? 'Unknown error') . "</p>\n";
    }
    
} catch (Exception $e) {
    ob_end_clean();
    echo "<h3>💥 EXCEPTION OCCURRED!</h3>\n";
    echo "<p>Error: " . $e->getMessage() . "</p>\n";
    echo "<p>File: " . $e->getFile() . "</p>\n";
    echo "<p>Line: " . $e->getLine() . "</p>\n";
}

echo "<h3>🔧 Next Steps:</h3>\n";
echo "<ul>\n";
echo "<li>If successful: The inventory add functionality is working correctly</li>\n";
echo "<li>If failed: Check the error message and fix the API endpoint</li>\n";
echo "<li>Test the frontend integration by checking the modal form data mapping</li>\n";
echo "</ul>\n";
?>

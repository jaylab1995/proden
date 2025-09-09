<?php
session_start();
require_once '../config.php';

// Simulate a logged-in user for testing
if (!isset($_SESSION['access_token'])) {
    $_SESSION['access_token'] = 'test_token';
}

// Test the inventory_add.php API with minimal required data
$test_data = [
    'site_name' => 'Test Site',
    'employee_name' => 'Test Employee',
    'position' => 'Test Position',
    'program_section' => 'Test Section',
    'equipment_type' => 'Desktop',
    'acquisition_type' => 'Purchase',
    'brand' => 'Test Brand',
    'model' => 'Test Model',
    'serial_number' => 'TEST' . time(),
    'property_number' => 'PROP' . time(),
    'division' => 'Test Division',
    'device_custodian' => 'Test Custodian',
    'recorded_by' => 'Test Recorder',
    'status' => 'Serviceable'
];

echo "<h2>Testing Inventory Add API</h2>";
echo "<pre>";
echo "Test Data:\n";
print_r($test_data);

// Make a POST request to the inventory_add.php API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/proden/api/v1/inventory_add.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($test_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_COOKIE, session_name() . '=' . session_id());

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "\nHTTP Response Code: " . $http_code . "\n";
echo "API Response:\n";
echo $response;
echo "</pre>";

// Also test database connection directly
echo "<h2>Database Connection Test</h2>";
echo "<pre>";
try {
    $testQuery = "SELECT COUNT(*) as count FROM inventory_equipment";
    $stmt = $pdo->prepare($testQuery);
    $stmt->execute();
    $result = $stmt->fetch();
    echo "Current equipment count in inventory: " . $result['count'] . "\n";
    echo "Database connection: OK\n";
} catch (Exception $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
echo "</pre>";
?>

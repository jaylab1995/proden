<?php
/**
 * Test External API Connection
 * This will test if the DSWD API is reachable
 */

require_once __DIR__ . '/../config.php';

echo "<h2>External API Connection Test</h2>\n";
echo "<p><strong>Testing API:</strong> " . $API_BASE_URL . "</p>\n";

// Test API connectivity
$apiUrl = $API_BASE_URL . '/login';
echo "<p><strong>Testing endpoint:</strong> " . $apiUrl . "</p>\n";

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['email' => 'test@test.com', 'password' => 'test']));

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "<h3>Connection Results:</h3>\n";
echo "<pre>\n";

if ($error) {
    echo "❌ CURL Error: " . $error . "\n";
} else {
    echo "✅ Connection successful!\n";
    echo "HTTP Code: " . $httpcode . "\n";
    
    if ($httpcode == 422) {
        echo "✅ API is responding correctly (422 = validation error for test credentials)\n";
    } elseif ($httpcode == 401) {
        echo "✅ API is responding correctly (401 = invalid credentials for test)\n";
    } else {
        echo "Response: " . substr($response, 0, 200) . "...\n";
    }
}

echo "</pre>\n";

echo "<p><strong>Test completed!</strong></p>\n";
?>

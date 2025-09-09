<?php
session_start();
require_once '../config.php';

// Simulate a proper session for testing
if (!isset($_SESSION['access_token'])) {
    $_SESSION['access_token'] = 'test_session_' . time();
}

echo "<h2>Debug Quick Equipment Save</h2>";
echo "<div id='debug-log'></div>";

// First, let's fix the database structure
try {
    // Check if clients_involved column exists and add it if missing
    $checkColumn = $pdo->query("SHOW COLUMNS FROM it_assessments LIKE 'clients_involved'");
    if ($checkColumn->rowCount() == 0) {
        $pdo->exec("ALTER TABLE it_assessments ADD COLUMN clients_involved TEXT NULL");
        echo "<p>✅ Added clients_involved column to it_assessments table</p>";
    } else {
        echo "<p>✅ clients_involved column already exists</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Database structure error: " . $e->getMessage() . "</p>";
}

// Now test the inventory add functionality
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function debugLog(message) {
    $('#debug-log').append('<p>' + new Date().toLocaleTimeString() + ': ' + message + '</p>');
    console.log(message);
}

function testEquipmentSave() {
    debugLog('🔍 Starting equipment save test...');
    
    // Test data similar to what the form would send
    const testData = {
        equipment_type: 'Desktop',
        acquisition_type: 'Procurement',
        brand: 'Test Brand',
        model: 'Test Model',
        property_number: 'TEST' + Date.now(),
        serial_number: 'SN' + Date.now(),
        employee_name: 'Test Employee',
        position: 'Test Position',
        site_name: 'DSWD Field Office V (Rawis)',
        division: 'Test Division',
        program_section: 'Test Section',
        device_custodian: 'Test Custodian',
        status: 'Serviceable',
        recorded_by: 'Test User'
    };
    
    debugLog('📤 Sending test data to inventory_add.php...');
    debugLog('Test Property Number: ' + testData.property_number);
    
    $.ajax({
        url: '../api/v1/inventory_add.php',
        method: 'POST',
        data: testData,
        dataType: 'json',
        beforeSend: function(xhr, settings) {
            debugLog('📋 Request details:');
            debugLog('URL: ' + settings.url);
            debugLog('Method: ' + settings.type);
            debugLog('Data: ' + JSON.stringify(testData));
        },
        success: function(response) {
            debugLog('✅ Success response received:');
            debugLog(JSON.stringify(response, null, 2));
            
            if (response.success) {
                debugLog('🎉 Equipment saved successfully! ID: ' + response.equipment_id);
                
                // Now test searching for it
                setTimeout(function() {
                    testEquipmentSearch(testData.property_number);
                }, 1000);
            } else {
                debugLog('❌ Save failed: ' + response.message);
            }
        },
        error: function(xhr, status, error) {
            debugLog('❌ AJAX Error:');
            debugLog('Status: ' + status);
            debugLog('Error: ' + error);
            debugLog('HTTP Status: ' + xhr.status);
            debugLog('Response Text: ' + xhr.responseText);
            
            if (xhr.status === 401) {
                debugLog('🔑 Authentication issue detected - checking session...');
                testSession();
            }
        }
    });
}

function testEquipmentSearch(propertyNumber) {
    debugLog('🔍 Testing equipment search for: ' + propertyNumber);
    
    $.ajax({
        url: '../api/v1/equipment_search.php',
        method: 'POST',
        data: { query: propertyNumber },
        dataType: 'json',
        success: function(response) {
            debugLog('🔍 Search response:');
            debugLog(JSON.stringify(response, null, 2));
            
            if (response.success && response.data && response.data.length > 0) {
                debugLog('✅ Equipment found in search results!');
                const equipment = response.data[0];
                debugLog('Found equipment: ' + equipment.property_number + ' - ' + equipment.equipment_type);
            } else {
                debugLog('❌ Equipment not found in search results');
            }
        },
        error: function(xhr, status, error) {
            debugLog('❌ Search error: ' + status + ' - ' + error);
        }
    });
}

function testSession() {
    debugLog('🔑 Testing session status...');
    
    $.ajax({
        url: '../debug/debug_db.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            debugLog('Session test response: ' + JSON.stringify(response, null, 2));
        },
        error: function(xhr, status, error) {
            debugLog('Session test error: ' + status + ' - ' + error);
        }
    });
}

// Start the test when page loads
$(document).ready(function() {
    debugLog('🚀 Debug page loaded, starting tests...');
    testSession();
    setTimeout(testEquipmentSave, 2000);
});
</script>

<style>
#debug-log {
    font-family: monospace;
    background: #f8f9fa;
    padding: 15px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    max-height: 600px;
    overflow-y: auto;
}
#debug-log p {
    margin: 2px 0;
    padding: 2px 0;
    border-bottom: 1px solid #eee;
}
</style>

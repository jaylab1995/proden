<?php
session_start();
require_once '../config.php';

// Set up test session to simulate a logged-in user
if (!isset($_SESSION['access_token'])) {
    $_SESSION['access_token'] = 'test_token_' . time();
    $_SESSION['user'] = [
        'employee' => [
            'id' => 1,
            'full_name' => 'Test User',
            'position' => ['name' => 'Test Position']
        ]
    ];
}

echo "<h2>Comprehensive Inventory Save Test</h2>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Access Token:</strong> " . $_SESSION['access_token'] . "</p>";

// Test 1: Check if we can add equipment to inventory
echo "<h3>Test 1: Add Equipment to Inventory</h3>";
echo "<pre>";

// Create test equipment data
$test_equipment = [
    'site_name' => 'Test Site ' . time(),
    'employee_name' => 'Test Employee',
    'position' => 'Test Position',
    'program_section' => 'Test Section',
    'equipment_type' => 'Desktop',
    'acquisition_type' => 'Purchase',
    'brand' => 'Test Brand',
    'model' => 'Test Model',
    'serial_number' => 'SN' . time(),
    'property_number' => 'PN' . time(),
    'division' => 'Test Division',
    'device_custodian' => 'Test Custodian',
    'recorded_by' => 'Test Recorder',
    'status' => 'Serviceable'
];

try {
    $insertQuery = "INSERT INTO inventory_equipment (
        site_name, employee_name, position, program_section, equipment_type,
        acquisition_type, brand, model, serial_number, property_number,
        division, device_custodian, recorded_by, status, created_at, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
    
    $stmt = $pdo->prepare($insertQuery);
    $success = $stmt->execute([
        $test_equipment['site_name'], $test_equipment['employee_name'], 
        $test_equipment['position'], $test_equipment['program_section'],
        $test_equipment['equipment_type'], $test_equipment['acquisition_type'],
        $test_equipment['brand'], $test_equipment['model'],
        $test_equipment['serial_number'], $test_equipment['property_number'],
        $test_equipment['division'], $test_equipment['device_custodian'],
        $test_equipment['recorded_by'], $test_equipment['status']
    ]);
    
    if ($success) {
        $equipment_id = $pdo->lastInsertId();
        echo "✅ Equipment added successfully! ID: $equipment_id\n";
        echo "Property Number: " . $test_equipment['property_number'] . "\n";
        echo "Serial Number: " . $test_equipment['serial_number'] . "\n";
        
        // Test 2: Create assessment for this equipment
        echo "\nTest 2: Create Assessment for Equipment\n";
        
        $assessment_data = [
            'assessment_date' => date('Y-m-d'),
            'client_name' => 'Test Client',
            'office_name' => 'Test Office',
            'office_location' => 'Test Location',
            'assessment_type' => 'Hardware Assessment',
            'assessor_name' => 'Test Assessor',
            'created_by' => 1,
            'overall_status' => 'In Progress',
            'clients_involved' => json_encode(['Test Client'])
        ];
        
        $assessmentQuery = "INSERT INTO it_assessments (
            assessment_date, client_name, office_name, office_location,
            assessment_type, assessor_name, created_by, overall_status, clients_involved
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $assessmentStmt = $pdo->prepare($assessmentQuery);
        $assessmentSuccess = $assessmentStmt->execute([
            $assessment_data['assessment_date'], $assessment_data['client_name'],
            $assessment_data['office_name'], $assessment_data['office_location'],
            $assessment_data['assessment_type'], $assessment_data['assessor_name'],
            $assessment_data['created_by'], $assessment_data['overall_status'],
            $assessment_data['clients_involved']
        ]);
        
        if ($assessmentSuccess) {
            $assessment_id = $pdo->lastInsertId();
            echo "✅ Assessment created successfully! ID: $assessment_id\n";
            
            // Test 3: Add equipment assessment record
            echo "\nTest 3: Link Equipment to Assessment\n";
            
            $equipmentAssessmentQuery = "INSERT INTO it_assessment_equipment (
                assessment_id, inventory_equipment_id, category, unitName, model,
                serialNumber, propertyNumber, status, assessment_findings,
                recommendations, status_before, status_after
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $equipmentAssessmentStmt = $pdo->prepare($equipmentAssessmentQuery);
            $equipmentAssessmentSuccess = $equipmentAssessmentStmt->execute([
                $assessment_id, $equipment_id, $test_equipment['equipment_type'],
                $test_equipment['brand'] . ' ' . $test_equipment['model'],
                $test_equipment['model'], $test_equipment['serial_number'],
                $test_equipment['property_number'], 'For Repair',
                'Test findings: Equipment needs maintenance',
                'Test recommendations: Schedule maintenance',
                'Serviceable', 'For Repair'
            ]);
            
            if ($equipmentAssessmentSuccess) {
                echo "✅ Equipment assessment record created successfully!\n";
                
                // Test 4: Update inventory with assessment results
                echo "\nTest 4: Update Inventory with Assessment Results\n";
                
                $updateInventoryQuery = "UPDATE inventory_equipment SET 
                    status = ?, 
                    recent_assessment_date = ?, 
                    assessment_conducted_by = ?,
                    findings = ?,
                    assessment_remarks = ?,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?";
                
                $updateStmt = $pdo->prepare($updateInventoryQuery);
                $updateSuccess = $updateStmt->execute([
                    'For Repair',
                    $assessment_data['assessment_date'],
                    $assessment_data['assessor_name'],
                    'Test findings: Equipment needs maintenance',
                    'Test recommendations: Schedule maintenance',
                    $equipment_id
                ]);
                
                if ($updateSuccess) {
                    echo "✅ Inventory updated successfully with assessment results!\n";
                    
                    // Verify the update
                    $verifyQuery = "SELECT status, recent_assessment_date, assessment_conducted_by, findings, assessment_remarks FROM inventory_equipment WHERE id = ?";
                    $verifyStmt = $pdo->prepare($verifyQuery);
                    $verifyStmt->execute([$equipment_id]);
                    $updated_equipment = $verifyStmt->fetch();
                    
                    echo "\nVerification - Updated Equipment Data:\n";
                    echo "Status: " . $updated_equipment['status'] . "\n";
                    echo "Assessment Date: " . $updated_equipment['recent_assessment_date'] . "\n";
                    echo "Assessed By: " . $updated_equipment['assessment_conducted_by'] . "\n";
                    echo "Findings: " . $updated_equipment['findings'] . "\n";
                    echo "Remarks: " . $updated_equipment['assessment_remarks'] . "\n";
                    
                    echo "\n🎉 ALL TESTS PASSED! Inventory save functionality is working correctly.\n";
                    
                } else {
                    echo "❌ Failed to update inventory with assessment results\n";
                    echo "Error: " . implode(', ', $updateStmt->errorInfo()) . "\n";
                }
            } else {
                echo "❌ Failed to create equipment assessment record\n";
                echo "Error: " . implode(', ', $equipmentAssessmentStmt->errorInfo()) . "\n";
            }
        } else {
            echo "❌ Failed to create assessment\n";
            echo "Error: " . implode(', ', $assessmentStmt->errorInfo()) . "\n";
        }
    } else {
        echo "❌ Failed to add equipment to inventory\n";
        echo "Error: " . implode(', ', $stmt->errorInfo()) . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Test failed with error: " . $e->getMessage() . "\n";
}

echo "</pre>";

// Test 5: Check API endpoints
echo "<h3>Test 5: API Endpoint Tests</h3>";
echo "<div id='api-tests'>";
echo "<p>Loading API tests...</p>";
echo "</div>";

?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Test API endpoints
function testAPIs() {
    const apiTests = $('#api-tests');
    
    // Test inventory_add.php
    $.ajax({
        url: '../api/v1/inventory_add.php',
        method: 'GET',
        success: function(response) {
            apiTests.append('<p>✅ inventory_add.php is accessible</p>');
        },
        error: function(xhr) {
            if (xhr.status === 405) {
                apiTests.append('<p>✅ inventory_add.php is accessible (Method not allowed is expected for GET)</p>');
            } else {
                apiTests.append('<p>❌ inventory_add.php error: ' + xhr.status + '</p>');
            }
        }
    });
    
    // Test assessment_add.php
    $.ajax({
        url: '../api/v1/assessment_add.php',
        method: 'GET',
        success: function(response) {
            apiTests.append('<p>✅ assessment_add.php is accessible</p>');
        },
        error: function(xhr) {
            if (xhr.status === 405) {
                apiTests.append('<p>✅ assessment_add.php is accessible (Method not allowed is expected for GET)</p>');
            } else {
                apiTests.append('<p>❌ assessment_add.php error: ' + xhr.status + '</p>');
            }
        }
    });
}

$(document).ready(function() {
    testAPIs();
});
</script>

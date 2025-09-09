<?php
session_start();
require_once '../config.php';

// Check if user is logged in
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    header('Location: ../login.php');
    exit;
}

$fullName = isset($_SESSION['user']['employee']['full_name']) ? $_SESSION['user']['employee']['full_name'] : 'Test User';
$userId = isset($_SESSION['user']['employee']['id']) ? $_SESSION['user']['employee']['id'] : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment API Test | DSWD FO5 ICTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .console-output {
            background-color: #1e1e1e;
            color: #d4d4d4;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            white-space: pre-wrap;
            max-height: 500px;
            overflow-y: auto;
        }
        .test-section {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .test-result {
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .test-success {
            background-color: #d1edff;
            border: 1px solid #0066cc;
            color: #004080;
        }
        .test-error {
            background-color: #ffebee;
            border: 1px solid #f44336;
            color: #c62828;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">🧪 Assessment API Test Suite</h1>
                
                <!-- Session Information -->
                <div class="test-section">
                    <h3>📋 Session Information</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>User:</strong> <?php echo htmlspecialchars($fullName); ?></p>
                            <p><strong>User ID:</strong> <?php echo $userId; ?></p>
                            <p><strong>Access Token:</strong> <?php echo isset($_SESSION['access_token']) ? '✅ Present' : '❌ Missing'; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
                            <p><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></p>
                            <p><strong>Current Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Assessment API Test -->
                <div class="test-section">
                    <h3>🔬 Assessment API Test</h3>
                    <p>This will test the assessment_add.php API with sample data.</p>
                    
                    <button type="button" class="btn btn-primary" onclick="testAssessmentAPI()">
                        🚀 Test Assessment Creation
                    </button>
                    
                    <div id="assessmentTestResult" class="test-result" style="display: none;"></div>
                    
                    <h5 class="mt-4">📊 Console Output:</h5>
                    <div id="assessmentConsole" class="console-output">Click the test button to see results...</div>
                </div>

                <!-- Equipment Data Test -->
                <div class="test-section">
                    <h3>⚙️ Sample Equipment Test</h3>
                    <p>Test with equipment from inventory database.</p>
                    
                    <button type="button" class="btn btn-secondary" onclick="getEquipmentList()">
                        📦 Get Equipment List
                    </button>
                    
                    <div id="equipmentList" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function log(message) {
            const console = document.getElementById('assessmentConsole');
            const timestamp = new Date().toLocaleTimeString();
            console.textContent += `[${timestamp}] ${message}\n`;
            console.scrollTop = console.scrollHeight;
        }

        function testAssessmentAPI() {
            log('🧪 Starting Assessment API Test...');
            
            // Prepare test data
            const assessmentData = new FormData();
            
            // Basic assessment information
            assessmentData.append('assessment_date', '2025-09-09');
            assessmentData.append('client_name', 'Test Client');
            assessmentData.append('office_name', 'Test Office');
            assessmentData.append('office_location', 'Test Location');
            assessmentData.append('assessment_type', 'Initial');
            assessmentData.append('assessor_name', '<?php echo addslashes($fullName); ?>');
            assessmentData.append('created_by', '<?php echo $userId; ?>');
            
            // Sample equipment (using equipment ID 1 if it exists)
            const selectedEquipment = [1];
            const equipmentAssessments = [{
                inventory_equipment_id: 1,
                assessment_findings: 'Test findings',
                recommendations: 'Test recommendations',
                status: 'Serviceable',
                status_before: 'Unknown',
                status_after: 'Serviceable',
                notes: 'Test assessment'
            }];
            const clientsInvolved = ['Test Client'];
            
            assessmentData.append('selected_equipment', JSON.stringify(selectedEquipment));
            assessmentData.append('equipment_assessments', JSON.stringify(equipmentAssessments));
            assessmentData.append('clients_involved', JSON.stringify(clientsInvolved));
            
            log('📤 Sending assessment data...');
            log('Equipment IDs: ' + JSON.stringify(selectedEquipment));
            log('Assessments: ' + JSON.stringify(equipmentAssessments));
            
            $.ajax({
                url: '../api/v1/assessment_add.php',
                method: 'POST',
                data: assessmentData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    log('🚀 Request sent to API...');
                },
                success: function(response) {
                    log('✅ API Response received');
                    log('Response type: ' + typeof response);
                    log('Raw response: ' + JSON.stringify(response, null, 2));
                    
                    // Parse if string
                    if (typeof response === 'string') {
                        try {
                            response = JSON.parse(response);
                            log('📝 Parsed response: ' + JSON.stringify(response, null, 2));
                        } catch (e) {
                            log('❌ Failed to parse response: ' + e.message);
                            log('Raw content: ' + response);
                            showResult('error', 'Failed to parse API response');
                            return;
                        }
                    }
                    
                    if (response.success) {
                        log('🎉 Assessment created successfully!');
                        showResult('success', 'Assessment API test passed! Assessment ID: ' + (response.assessment_id || 'Unknown'));
                    } else {
                        log('❌ Assessment creation failed');
                        log('Error: ' + (response.message || 'Unknown error'));
                        log('Details: ' + JSON.stringify(response, null, 2));
                        showResult('error', 'Assessment creation failed: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function(xhr, status, error) {
                    log('❌ AJAX Error occurred');
                    log('Status: ' + status);
                    log('Error: ' + error);
                    log('Status Code: ' + xhr.status);
                    log('Response Text: ' + xhr.responseText);
                    
                    showResult('error', `AJAX Error: ${error} (Status: ${xhr.status})`);
                }
            });
        }

        function getEquipmentList() {
            log('📦 Fetching equipment list...');
            
            $.ajax({
                url: '../api/v1/equipment_search.php',
                method: 'GET',
                data: { search: '', limit: 5 },
                success: function(response) {
                    log('📊 Equipment list received');
                    
                    if (response.success && response.data) {
                        let html = '<h5>Available Equipment:</h5><ul class="list-group">';
                        response.data.forEach(function(equipment) {
                            html += `<li class="list-group-item">
                                <strong>ID ${equipment.id}:</strong> ${equipment.equipment_type} - 
                                ${equipment.brand} ${equipment.model} (${equipment.property_number})
                            </li>`;
                        });
                        html += '</ul>';
                        $('#equipmentList').html(html);
                        
                        log('✅ Equipment list displayed');
                    } else {
                        log('❌ No equipment found or API error');
                        $('#equipmentList').html('<div class="alert alert-warning">No equipment found or API error</div>');
                    }
                },
                error: function(xhr, status, error) {
                    log('❌ Failed to fetch equipment: ' + error);
                    $('#equipmentList').html('<div class="alert alert-danger">Failed to fetch equipment: ' + error + '</div>');
                }
            });
        }

        function showResult(type, message) {
            const resultDiv = $('#assessmentTestResult');
            resultDiv.removeClass('test-success test-error');
            resultDiv.addClass(type === 'success' ? 'test-success' : 'test-error');
            resultDiv.html(type === 'success' ? '✅ ' + message : '❌ ' + message);
            resultDiv.show();
        }

        // Auto-load equipment list on page load
        $(document).ready(function() {
            log('🌟 Assessment API Test Suite loaded');
            log('User: <?php echo addslashes($fullName); ?>');
            log('Ready to test...');
            
            // Auto-load equipment list
            setTimeout(getEquipmentList, 1000);
        });
    </script>
</body>
</html>

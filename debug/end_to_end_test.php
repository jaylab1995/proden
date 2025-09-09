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
    <title>End-to-End System Test | DSWD FO5 ICTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .test-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .test-pass { border-left: 5px solid #28a745; background-color: #f8fff9; }
        .test-fail { border-left: 5px solid #dc3545; background-color: #fff8f8; }
        .test-running { border-left: 5px solid #007bff; background-color: #f8f9ff; }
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
        .step {
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            background-color: #f8f9fa;
        }
        .step.completed { background-color: #d4edda; }
        .step.failed { background-color: #f8d7da; }
        .step.running { background-color: #d1ecf1; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">🧪 End-to-End System Test</h1>
                <p class="lead">This comprehensive test validates the entire DSWD FO5 ICTMS assessment workflow from equipment search to final assessment creation and history tracking.</p>
                
                <!-- Test Progress Overview -->
                <div class="test-card">
                    <h3>📊 Test Progress</h3>
                    <div id="progressOverview">
                        <div class="progress mb-3">
                            <div id="progressBar" class="progress-bar" style="width: 0%"></div>
                        </div>
                        <div id="testSteps">
                            <div class="step" id="step1">1. Database Connection Test</div>
                            <div class="step" id="step2">2. Equipment Search Test</div>
                            <div class="step" id="step3">3. Equipment Addition Test</div>
                            <div class="step" id="step4">4. Assessment Creation Test</div>
                            <div class="step" id="step5">5. Assessment Retrieval Test</div>
                            <div class="step" id="step6">6. Assessment History Test</div>
                            <div class="step" id="step7">7. Assessment Update Test</div>
                            <div class="step" id="step8">8. Print Functionality Test</div>
                            <div class="step" id="step9">9. Cleanup Test</div>
                        </div>
                    </div>
                </div>

                <!-- Test Controls -->
                <div class="test-card">
                    <h3>🎮 Test Controls</h3>
                    <button id="runFullTest" class="btn btn-primary btn-lg">🚀 Run Full System Test</button>
                    <button id="quickTest" class="btn btn-secondary ms-2">⚡ Quick Test</button>
                    <button id="stopTest" class="btn btn-danger ms-2" disabled>🛑 Stop Test</button>
                </div>

                <!-- Test Results -->
                <div id="testResults" class="test-card" style="display: none;">
                    <h3>📋 Test Results</h3>
                    <div id="resultsSummary"></div>
                </div>

                <!-- Console Output -->
                <div class="test-card">
                    <h3>💻 Test Console</h3>
                    <div id="console" class="console-output">System ready for testing...\nClick 'Run Full System Test' to begin comprehensive testing.</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let testRunning = false;
        let currentStep = 0;
        const totalSteps = 9;
        let testResults = [];

        function log(message, type = 'info') {
            const console = document.getElementById('console');
            const timestamp = new Date().toLocaleTimeString();
            const prefix = type === 'error' ? '❌' : type === 'success' ? '✅' : type === 'warn' ? '⚠️' : 'ℹ️';
            console.textContent += `[${timestamp}] ${prefix} ${message}\n`;
            console.scrollTop = console.scrollHeight;
        }

        function updateProgress() {
            const percentage = (currentStep / totalSteps) * 100;
            document.getElementById('progressBar').style.width = percentage + '%';
            document.getElementById('progressBar').textContent = Math.round(percentage) + '%';
        }

        function updateStep(stepNum, status) {
            const step = document.getElementById(`step${stepNum}`);
            step.className = 'step ' + status;
            if (status === 'running') {
                step.innerHTML = step.innerHTML.replace(/^\d+\./, `${stepNum}. 🔄`);
            } else if (status === 'completed') {
                step.innerHTML = step.innerHTML.replace(/🔄|^\d+\./, `${stepNum}. ✅`);
            } else if (status === 'failed') {
                step.innerHTML = step.innerHTML.replace(/🔄|^\d+\./, `${stepNum}. ❌`);
            }
        }

        async function runStep(stepNum, description, testFunction) {
            currentStep = stepNum;
            updateProgress();
            updateStep(stepNum, 'running');
            log(`Step ${stepNum}: ${description}`);
            
            try {
                const result = await testFunction();
                updateStep(stepNum, 'completed');
                testResults.push({ step: stepNum, description, status: 'pass', result });
                log(`Step ${stepNum} completed successfully`, 'success');
                return result;
            } catch (error) {
                updateStep(stepNum, 'failed');
                testResults.push({ step: stepNum, description, status: 'fail', error: error.message });
                log(`Step ${stepNum} failed: ${error.message}`, 'error');
                throw error;
            }
        }

        // Test Functions
        async function testDatabaseConnection() {
            const response = await fetch('../api/v1/debug_db.php');
            const data = await response.json();
            if (!data.success) throw new Error('Database connection failed');
            return data;
        }

        async function testEquipmentSearch() {
            const response = await fetch('../api/v1/equipment_search.php?search=test&limit=5');
            const data = await response.json();
            if (!data.success) throw new Error('Equipment search API failed');
            return data;
        }

        async function testEquipmentAddition() {
            const formData = new FormData();
            formData.append('equipment_type', 'Desktop Computer');
            formData.append('property_number', 'TEST-' + Date.now());
            formData.append('serial_number', 'SN-TEST-' + Date.now());
            formData.append('brand', 'Test Brand');
            formData.append('model', 'Test Model');
            formData.append('status', 'Serviceable');
            formData.append('employee_name', 'Test Employee');
            formData.append('site_name', 'Test Site');
            formData.append('recorded_by', '<?php echo addslashes($fullName); ?>');

            const response = await fetch('../api/v1/inventory_add.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (!data.success) throw new Error(data.message || 'Equipment addition failed');
            return data;
        }

        async function testAssessmentCreation(equipmentId) {
            const formData = new FormData();
            formData.append('assessment_date', '2025-09-09');
            formData.append('client_name', 'End-to-End Test Client');
            formData.append('office_name', 'Test Office');
            formData.append('office_location', 'Test Location');
            formData.append('assessment_type', 'Initial');
            formData.append('assessor_name', '<?php echo addslashes($fullName); ?>');
            formData.append('created_by', '<?php echo $userId; ?>');
            formData.append('selected_equipment', JSON.stringify([equipmentId]));
            formData.append('equipment_assessments', JSON.stringify([{
                inventory_equipment_id: equipmentId,
                assessment_findings: 'End-to-end test findings',
                recommendations: 'End-to-end test recommendations',
                status: 'Serviceable',
                status_before: 'Unknown',
                status_after: 'Serviceable'
            }]));
            formData.append('clients_involved', JSON.stringify(['End-to-End Test Client']));

            const response = await fetch('../api/v1/assessment_add.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (!data.success) throw new Error(data.message || 'Assessment creation failed');
            return data;
        }

        async function testAssessmentRetrieval(assessmentId) {
            const response = await fetch(`../api/v1/itassess_view.php?id=${assessmentId}&user_id=<?php echo $userId; ?>`);
            const data = await response.json();
            if (!data.success) throw new Error('Assessment retrieval failed');
            return data;
        }

        async function testAssessmentHistory(equipmentId) {
            const response = await fetch('../api/v1/assessment_history.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `equipment_id=${equipmentId}`
            });
            const data = await response.json();
            if (!data.success) throw new Error('Assessment history retrieval failed');
            return data;
        }

        async function testAssessmentUpdate(assessmentId) {
            const formData = new FormData();
            formData.append('id', assessmentId);
            formData.append('client_name', 'Updated Test Client');
            formData.append('assessment_date', '2025-09-09');
            formData.append('office_name', 'Updated Test Office');
            formData.append('office_location', 'Updated Test Location');

            const response = await fetch('../api/v1/itassess_update.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (!data.success) throw new Error(data.message || 'Assessment update failed');
            return data;
        }

        async function testPrintFunctionality(assessmentId) {
            const response = await fetch(`print_assessment.php?id=${assessmentId}`);
            if (!response.ok) throw new Error('Print functionality failed');
            return { success: true, message: 'Print page loads correctly' };
        }

        async function testCleanup(assessmentId, equipmentId) {
            // Delete test assessment
            const deleteResponse = await fetch(`../api/v1/itassess_delete.php?id=${assessmentId}`, {
                method: 'DELETE'
            });
            const deleteData = await deleteResponse.json();
            if (!deleteData.success) throw new Error('Assessment cleanup failed');

            // Delete test equipment
            const equipDeleteResponse = await fetch(`../api/v1/inventory_delete.php?id=${equipmentId}`, {
                method: 'DELETE'
            });
            
            return { success: true, message: 'Cleanup completed' };
        }

        async function runFullSystemTest() {
            if (testRunning) return;
            
            testRunning = true;
            currentStep = 0;
            testResults = [];
            
            document.getElementById('runFullTest').disabled = true;
            document.getElementById('stopTest').disabled = false;
            document.getElementById('testResults').style.display = 'none';
            
            log('🚀 Starting comprehensive end-to-end system test...');
            
            try {
                // Step 1: Database Connection
                await runStep(1, 'Testing database connection', testDatabaseConnection);
                
                // Step 2: Equipment Search
                await runStep(2, 'Testing equipment search functionality', testEquipmentSearch);
                
                // Step 3: Equipment Addition
                const equipmentResult = await runStep(3, 'Testing equipment addition', testEquipmentAddition);
                const testEquipmentId = equipmentResult.equipment_id;
                
                // Step 4: Assessment Creation
                const assessmentResult = await runStep(4, 'Testing assessment creation', 
                    () => testAssessmentCreation(testEquipmentId));
                const testAssessmentId = assessmentResult.assessment_id;
                
                // Step 5: Assessment Retrieval
                await runStep(5, 'Testing assessment retrieval', 
                    () => testAssessmentRetrieval(testAssessmentId));
                
                // Step 6: Assessment History
                await runStep(6, 'Testing assessment history', 
                    () => testAssessmentHistory(testEquipmentId));
                
                // Step 7: Assessment Update
                await runStep(7, 'Testing assessment update', 
                    () => testAssessmentUpdate(testAssessmentId));
                
                // Step 8: Print Functionality
                await runStep(8, 'Testing print functionality', 
                    () => testPrintFunctionality(testAssessmentId));
                
                // Step 9: Cleanup
                await runStep(9, 'Cleaning up test data', 
                    () => testCleanup(testAssessmentId, testEquipmentId));
                
                // Test completed successfully
                log('🎉 All tests completed successfully!', 'success');
                showTestResults('All tests passed! System is fully functional.');
                
            } catch (error) {
                log('❌ Test suite failed: ' + error.message, 'error');
                showTestResults('Test suite failed. See console for details.');
            } finally {
                testRunning = false;
                document.getElementById('runFullTest').disabled = false;
                document.getElementById('stopTest').disabled = true;
            }
        }

        function showTestResults(summary) {
            const resultsDiv = document.getElementById('testResults');
            const summaryDiv = document.getElementById('resultsSummary');
            
            const passCount = testResults.filter(r => r.status === 'pass').length;
            const failCount = testResults.filter(r => r.status === 'fail').length;
            
            summaryDiv.innerHTML = `
                <h4>${summary}</h4>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h5>${passCount}</h5>
                                <p>Tests Passed</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <h5>${failCount}</h5>
                                <p>Tests Failed</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h5>${testResults.length}</h5>
                                <p>Total Tests</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            resultsDiv.style.display = 'block';
        }

        // Event Listeners
        document.getElementById('runFullTest').addEventListener('click', runFullSystemTest);
        
        document.getElementById('quickTest').addEventListener('click', async function() {
            log('⚡ Running quick test...');
            try {
                await testDatabaseConnection();
                await testEquipmentSearch();
                log('✅ Quick test completed successfully!', 'success');
            } catch (error) {
                log('❌ Quick test failed: ' + error.message, 'error');
            }
        });

        // Initial status
        log('🌟 End-to-End Test Suite Ready');
        log('User: <?php echo addslashes($fullName); ?>');
        log('User ID: <?php echo $userId; ?>');
        log('Environment: <?php echo $environment; ?>');
    </script>
</body>
</html>

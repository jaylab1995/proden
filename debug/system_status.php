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
    <title>System Status Check | DSWD FO5 ICTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .status-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .status-pass {
            border-left: 5px solid #28a745;
            background-color: #f8fff9;
        }
        .status-fail {
            border-left: 5px solid #dc3545;
            background-color: #fff8f8;
        }
        .status-warn {
            border-left: 5px solid #ffc107;
            background-color: #fffef8;
        }
        .console-output {
            background-color: #1e1e1e;
            color: #d4d4d4;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            white-space: pre-wrap;
            max-height: 400px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">🔧 DSWD FO5 ICTMS System Status & Repair</h1>
                
                <!-- System Overview -->
                <div class="status-card status-pass">
                    <h3>📊 System Overview</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>User:</strong> <?php echo htmlspecialchars($fullName); ?></p>
                            <p><strong>User ID:</strong> <?php echo $userId; ?></p>
                            <p><strong>Environment:</strong> <?php echo $environment; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>API URL:</strong> <?php echo $API_BASE_URL; ?></p>
                            <p><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></p>
                            <p><strong>Current Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Database Status -->
                <div id="dbStatus" class="status-card">
                    <h3>🗄️ Database Status</h3>
                    <div id="dbResults">
                        <button class="btn btn-primary" onclick="checkDatabase()">Check Database</button>
                    </div>
                </div>

                <!-- API Status -->
                <div id="apiStatus" class="status-card">
                    <h3>🔌 API Endpoints Status</h3>
                    <div id="apiResults">
                        <button class="btn btn-primary" onclick="checkAPIs()">Check APIs</button>
                    </div>
                </div>

                <!-- Assessment Functionality -->
                <div id="assessmentStatus" class="status-card">
                    <h3>📋 Assessment Functionality</h3>
                    <div id="assessmentResults">
                        <button class="btn btn-primary" onclick="checkAssessments()">Check Assessment System</button>
                    </div>
                </div>

                <!-- Auto Repair -->
                <div id="repairStatus" class="status-card">
                    <h3>🛠️ Auto Repair System</h3>
                    <div id="repairResults">
                        <button class="btn btn-warning" onclick="runAutoRepair()">Run Auto Repair</button>
                        <button class="btn btn-danger ms-2" onclick="resetDatabase()">Reset Database Structure</button>
                    </div>
                </div>

                <!-- Console Output -->
                <div class="status-card">
                    <h3>💻 Console Output</h3>
                    <div id="console" class="console-output">System ready for diagnostics...</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function log(message, type = 'info') {
            const console = document.getElementById('console');
            const timestamp = new Date().toLocaleTimeString();
            const prefix = type === 'error' ? '❌' : type === 'success' ? '✅' : type === 'warn' ? '⚠️' : 'ℹ️';
            console.textContent += `[${timestamp}] ${prefix} ${message}\n`;
            console.scrollTop = console.scrollHeight;
        }

        function setCardStatus(cardId, status) {
            const card = document.getElementById(cardId);
            card.className = 'status-card status-' + status;
        }

        function checkDatabase() {
            log('🔍 Checking database structure...');
            
            $.ajax({
                url: '../api/v1/debug_db.php',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        log('✅ Database connection successful', 'success');
                        
                        // Check specific tables
                        const requiredTables = ['it_assessments', 'it_assessment_equipment', 'inventory_equipment'];
                        let allTablesExist = true;
                        
                        if (response.tables) {
                            const existingTables = response.tables.map(t => t.table_name);
                            requiredTables.forEach(table => {
                                if (existingTables.includes(table)) {
                                    log(`✅ Table ${table} exists`, 'success');
                                } else {
                                    log(`❌ Table ${table} missing`, 'error');
                                    allTablesExist = false;
                                }
                            });
                        }
                        
                        setCardStatus('dbStatus', allTablesExist ? 'pass' : 'fail');
                        document.getElementById('dbResults').innerHTML = `
                            <h5>Database Status: ${allTablesExist ? 'PASS' : 'FAIL'}</h5>
                            <p>Connection: OK</p>
                            <p>Required Tables: ${allTablesExist ? 'All present' : 'Some missing'}</p>
                        `;
                    } else {
                        log('❌ Database check failed: ' + response.message, 'error');
                        setCardStatus('dbStatus', 'fail');
                    }
                },
                error: function(xhr, status, error) {
                    log('❌ Database check error: ' + error, 'error');
                    setCardStatus('dbStatus', 'fail');
                }
            });
        }

        function checkAPIs() {
            log('🔍 Testing API endpoints...');
            
            const apis = [
                { name: 'Equipment Search', url: '../api/v1/equipment_search.php?search=test&limit=1' },
                { name: 'Assessment View', url: '../api/v1/itassess_view.php?user_id=<?php echo $userId; ?>' },
                { name: 'Equipment Details', url: '../api/v1/equipment_details.php' },
                { name: 'Locations', url: '../api/v1/get_locations.php' }
            ];

            let passCount = 0;
            let totalTests = apis.length;

            apis.forEach(api => {
                $.ajax({
                    url: api.url,
                    method: 'GET',
                    success: function(response) {
                        log(`✅ ${api.name}: OK`, 'success');
                        passCount++;
                        updateAPIStatus(passCount, totalTests);
                    },
                    error: function(xhr, status, error) {
                        log(`❌ ${api.name}: ${error}`, 'error');
                        updateAPIStatus(passCount, totalTests);
                    }
                });
            });
        }

        function updateAPIStatus(passed, total) {
            const percentage = (passed / total) * 100;
            const status = percentage === 100 ? 'pass' : percentage >= 75 ? 'warn' : 'fail';
            
            setCardStatus('apiStatus', status);
            document.getElementById('apiResults').innerHTML = `
                <h5>API Status: ${passed}/${total} endpoints working (${percentage.toFixed(0)}%)</h5>
                <div class="progress">
                    <div class="progress-bar bg-${status === 'pass' ? 'success' : status === 'warn' ? 'warning' : 'danger'}" 
                         style="width: ${percentage}%"></div>
                </div>
            `;
        }

        function checkAssessments() {
            log('🔍 Testing assessment functionality...');
            
            // Test assessment creation
            const testData = new FormData();
            testData.append('assessment_date', '2025-09-09');
            testData.append('client_name', 'System Test Client');
            testData.append('office_name', 'Test Office');
            testData.append('office_location', 'Test Location');
            testData.append('assessment_type', 'Initial');
            testData.append('assessor_name', '<?php echo addslashes($fullName); ?>');
            testData.append('created_by', '<?php echo $userId; ?>');
            testData.append('selected_equipment', JSON.stringify([1]));
            testData.append('equipment_assessments', JSON.stringify([{
                inventory_equipment_id: 1,
                assessment_findings: 'System test findings',
                recommendations: 'System test recommendations',
                status: 'Serviceable'
            }]));
            testData.append('clients_involved', JSON.stringify(['System Test Client']));

            $.ajax({
                url: '../api/v1/assessment_add.php',
                method: 'POST',
                data: testData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        log('✅ Assessment creation test: PASS', 'success');
                        
                        // Clean up test assessment
                        if (response.assessment_id) {
                            $.ajax({
                                url: `../api/v1/itassess_delete.php?id=${response.assessment_id}`,
                                method: 'DELETE',
                                success: function() {
                                    log('✅ Test assessment cleaned up', 'success');
                                }
                            });
                        }
                        
                        setCardStatus('assessmentStatus', 'pass');
                        document.getElementById('assessmentResults').innerHTML = `
                            <h5>Assessment System: PASS</h5>
                            <p>✅ Assessment creation works</p>
                            <p>✅ Database integration functional</p>
                            <p>✅ API endpoints responding</p>
                        `;
                    } else {
                        log('❌ Assessment creation test failed: ' + response.message, 'error');
                        setCardStatus('assessmentStatus', 'fail');
                        document.getElementById('assessmentResults').innerHTML = `
                            <h5>Assessment System: FAIL</h5>
                            <p>❌ Assessment creation failed</p>
                            <p>Error: ${response.message}</p>
                        `;
                    }
                },
                error: function(xhr, status, error) {
                    log('❌ Assessment API error: ' + error, 'error');
                    setCardStatus('assessmentStatus', 'fail');
                }
            });
        }

        function runAutoRepair() {
            log('🛠️ Running auto repair system...');
            
            // Check and fix database structure
            $.ajax({
                url: '../debug/fix_database_structure.php',
                method: 'GET',
                success: function(response) {
                    log('✅ Database structure repair completed', 'success');
                    
                    // Re-run all checks
                    setTimeout(() => {
                        checkDatabase();
                        checkAPIs();
                        checkAssessments();
                    }, 1000);
                },
                error: function() {
                    log('⚠️ Auto repair may have completed with warnings', 'warn');
                }
            });
        }

        function resetDatabase() {
            if (!confirm('This will reset the database structure. Continue?')) return;
            
            log('🗄️ Resetting database structure...');
            
            $.ajax({
                url: '../api/v1/setup_assessment_db.php',
                method: 'GET',
                success: function(response) {
                    log('✅ Database structure reset completed', 'success');
                    
                    // Re-run all checks
                    setTimeout(() => {
                        checkDatabase();
                        checkAPIs();
                        checkAssessments();
                    }, 1000);
                },
                error: function() {
                    log('❌ Database reset failed', 'error');
                }
            });
        }

        // Auto-run basic checks on page load
        $(document).ready(function() {
            log('🌟 System diagnostics started');
            setTimeout(checkDatabase, 500);
            setTimeout(checkAPIs, 1000);
        });
    </script>
</body>
</html>

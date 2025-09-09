<?php
require_once '../config.php';

$equipment_id = $_POST['equipment_id'] ?? $_GET['equipment_id'] ?? 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced Equipment History Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Enhanced Equipment History API Test</h2>
        <p class="text-muted">Testing improved latest status determination logic</p>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Test Enhanced API</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="equipment_id" class="form-label">Equipment ID:</label>
                                <input type="number" class="form-control" id="equipment_id" name="equipment_id" 
                                       value="<?php echo $equipment_id; ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Test Enhanced API</button>
                        </form>
                        
                        <?php if ($equipment_id): ?>
                        <hr>
                        <h6>Enhanced API Response:</h6>
                        <div id="enhanced-api-result"></div>
                        
                        <script>
                            fetch('../api/v1/assessment_history.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: 'equipment_id=<?php echo $equipment_id; ?>'
                            })
                            .then(response => response.json())
                            .then(data => {
                                const resultDiv = document.getElementById('enhanced-api-result');
                                resultDiv.innerHTML = '<pre style="background: #f8f9fa; padding: 15px; border-radius: 5px; max-height: 400px; overflow-y: auto;">' + JSON.stringify(data, null, 2) + '</pre>';
                                
                                // Test latest determination logic
                                if (data.success && data.data) {
                                    const isInventoryNewer = data.data.inventory_is_newer;
                                    const latestInfo = document.createElement('div');
                                    latestInfo.className = 'alert mt-3 ' + (isInventoryNewer ? 'alert-warning' : 'alert-info');
                                    latestInfo.innerHTML = `
                                        <h6><strong>Latest Status Determination:</strong></h6>
                                        <p class="mb-2">Inventory is newer than last assessment: <strong>${isInventoryNewer ? 'YES' : 'NO'}</strong></p>
                                        <p class="mb-2">
                                            ${isInventoryNewer ? 
                                                '<strong>✓ Latest status should come from inventory:</strong> ' + (data.data.inventory_status || 'N/A') :
                                                '<strong>✓ Latest status should come from most recent assessment</strong>'
                                            }
                                        </p>
                                        <hr>
                                        <small>
                                            <strong>Inventory Modified:</strong> ${data.data.inventory_modified || 'N/A'}<br>
                                            <strong>Latest Assessment Date:</strong> ${data.data.latest_assessment_date || 'N/A'}<br>
                                            <strong>Total Assessments:</strong> ${data.total_assessments || 0}
                                        </small>
                                    `;
                                    resultDiv.appendChild(latestInfo);
                                }
                            })
                            .catch(error => {
                                document.getElementById('enhanced-api-result').innerHTML = 
                                    '<div class="alert alert-danger">Error: ' + error.message + '</div>';
                            });
                        </script>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Visual Timeline Preview</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($equipment_id): ?>
                        <div id="timeline-preview"></div>
                        
                        <style>
                            .timeline {
                                position: relative;
                                padding-left: 30px;
                            }
                            .timeline::before {
                                content: '';
                                position: absolute;
                                left: 15px;
                                top: 0;
                                bottom: 0;
                                width: 2px;
                                background: #e9ecef;
                            }
                            .timeline-item {
                                position: relative;
                                margin-bottom: 20px;
                            }
                            .timeline-marker {
                                position: absolute;
                                left: -22px;
                                top: 5px;
                                width: 30px;
                                height: 30px;
                                border-radius: 50%;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 12px;
                                font-weight: bold;
                                color: white;
                            }
                            .bg-success {
                                background-color: #198754 !important;
                            }
                            .bg-secondary {
                                background-color: #6c757d !important;
                            }
                            .timeline-content {
                                margin-left: 20px;
                            }
                        </style>
                        
                        <script>
                            fetch('../api/v1/assessment_history.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: 'equipment_id=<?php echo $equipment_id; ?>'
                            })
                            .then(response => response.json())
                            .then(data => {
                                const previewDiv = document.getElementById('timeline-preview');
                                
                                if (data.success && data.data) {
                                    let timelineHtml = '<div class="timeline">';
                                    
                                    const showInventoryAsLatest = data.data.inventory_is_newer;
                                    const inventoryStatus = data.data.inventory_status;
                                    const inventoryModified = data.data.inventory_modified;
                                    
                                    // Add inventory status as latest if it's newer
                                    if (showInventoryAsLatest && inventoryStatus) {
                                        const inventoryDate = inventoryModified ? new Date(inventoryModified).toLocaleDateString('en-PH') : 'Unknown Date';
                                        timelineHtml += `
                                            <div class="timeline-item">
                                                <div class="timeline-marker bg-success">
                                                    <i class="material-icons" style="font-size: 14px;">inventory</i>
                                                </div>
                                                <div class="timeline-content">
                                                    <div class="card border-success">
                                                        <div class="card-header">
                                                            <h6 class="mb-0">
                                                                Current Inventory Status 
                                                                <span class="badge bg-success ms-2">Latest</span>
                                                            </h6>
                                                            <small class="text-muted">${inventoryDate}</small>
                                                        </div>
                                                        <div class="card-body">
                                                            <small><strong>Status:</strong> 
                                                                <span class="badge bg-primary">${inventoryStatus}</span>
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `;
                                    }
                                    
                                    // Add assessments
                                    if (data.data.assessments && data.data.assessments.length > 0) {
                                        data.data.assessments.forEach((assessment, index) => {
                                            const assessmentDate = new Date(assessment.assessment_date).toLocaleDateString('en-PH');
                                            const isLatest = !showInventoryAsLatest && index === 0;
                                            
                                            timelineHtml += `
                                                <div class="timeline-item">
                                                    <div class="timeline-marker ${isLatest ? 'bg-success' : 'bg-secondary'}">
                                                        ${showInventoryAsLatest ? index + 2 : index + 1}
                                                    </div>
                                                    <div class="timeline-content">
                                                        <div class="card ${isLatest ? 'border-success' : ''}">
                                                            <div class="card-header">
                                                                <h6 class="mb-0">
                                                                    ${assessment.assessment_type || 'Assessment'} 
                                                                    ${isLatest ? '<span class="badge bg-success ms-2">Latest</span>' : ''}
                                                                </h6>
                                                                <small class="text-muted">${assessmentDate}</small>
                                                            </div>
                                                            <div class="card-body">
                                                                <small><strong>Status:</strong> 
                                                                    <span class="badge bg-secondary">${assessment.assessment_status || 'N/A'}</span>
                                                                </small><br>
                                                                <small><strong>Client:</strong> ${assessment.client_name || 'N/A'}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            `;
                                        });
                                    }
                                    
                                    timelineHtml += '</div>';
                                    previewDiv.innerHTML = timelineHtml;
                                } else {
                                    previewDiv.innerHTML = '<div class="alert alert-warning">No data available</div>';
                                }
                            })
                            .catch(error => {
                                document.getElementById('timeline-preview').innerHTML = 
                                    '<div class="alert alert-danger">Error loading preview: ' + error.message + '</div>';
                            });
                        </script>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

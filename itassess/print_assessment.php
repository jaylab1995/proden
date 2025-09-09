<?php
session_start();
require_once __DIR__ . '/../config.php';

// Check if user is logged in
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    header('Location: ../login.php');
    exit;
}

// Get assessment ID from URL
$assessment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$auto_print = isset($_GET['auto_print']) && $_GET['auto_print'] === 'true';

if (!$assessment_id) {
    die('Assessment ID is required');
}

try {
    // Get assessment details with clients information
    $assessmentQuery = "SELECT 
        a.id, a.assessment_date, a.client_name, a.office_name, a.office_location,
        a.assessment_type, a.assessor_name, a.overall_status, a.clients_involved,
        a.created_at
        FROM it_assessments a 
        WHERE a.id = ?";
    
    $stmt = $pdo->prepare($assessmentQuery);
    $stmt->execute([$assessment_id]);
    $assessment = $stmt->fetch();
    
    if (!$assessment) {
        die('Assessment not found');
    }
    
    // Get equipment details for this assessment with latest inventory status
    $equipmentQuery = "SELECT 
        ae.assessment_id,
        ae.inventory_equipment_id,
        ie.equipment_type, 
        ie.property_number, 
        ie.serial_number,
        ie.brand, 
        ie.model, 
        ie.employee_name, 
        ie.site_name, 
        ie.status as current_status,
        ie.findings as latest_findings,
        ie.assessment_remarks as recommendations,
        ie.updated_at as inventory_updated,
        ae.created_at as assessment_created
        FROM it_assessment_equipment ae
        JOIN inventory_equipment ie ON ae.inventory_equipment_id = ie.id
        WHERE ae.assessment_id = ?
        ORDER BY ie.property_number";
    
    $equipmentStmt = $pdo->prepare($equipmentQuery);
    $equipmentStmt->execute([$assessment_id]);
    $equipment_list = $equipmentStmt->fetchAll();
    
    // Parse clients involved from JSON
    $clients_involved = [];
    if (!empty($assessment['clients_involved'])) {
        $clients_involved = json_decode($assessment['clients_involved'], true) ?: [];
    }
    
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Assessment Report - <?php echo htmlspecialchars($assessment['client_name']); ?></title>
    <style>
        @page {
            size: A4;
            margin: 0.5in;
        }
        
        @media print {
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
            body { font-family: Tahoma, sans-serif; font-size: 11pt; line-height: 1.4; }
        }
        
        body {
            font-family: Tahoma, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        
        .report-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo {
            width: 150px;
            height: auto;
            margin-bottom: 10px;
        }
        
        .header-text {
            font-size: 10pt;
            line-height: 1.2;
            margin-bottom: 5px;
        }
        
        .title {
            font-size: 14pt;
            font-weight: bold;
            margin: 20px 0;
            text-transform: uppercase;
        }
        
        .assessment-statement {
            text-align: center;
            margin: 30px 0;
            font-size: 11pt;
        }
        
        .equipment-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .equipment-table th,
        .equipment-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        .equipment-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: center;
        }
        
        .signature-box {
            text-align: center;
            width: 45%;
        }
        
        .signature-line {
            border-bottom: 1px solid #000;
            height: 80px;
            margin: 30px 0 15px 0;
        }
        
        /* Special styling for ICTMS copy with two signatures */
        .ictms-signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        
        .ictms-signature-box {
            text-align: center;
            width: 40%;
            margin: 0 20px;
        }
        
        .copy-label {
            text-align: right;
            margin-top: 40px;
            font-size: 10pt;
            font-weight: bold;
            padding: 5px 10px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
            display: inline-block;
            float: right;
        }
        
        .copy-section {
            position: relative;
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .no-print {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Print Controls -->
    <div class="no-print">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <a href="myassessment.php" style="text-decoration: none; color: #333; padding: 8px 16px; border: 1px solid #ccc; border-radius: 4px;">
                ← Back to Assessments
            </a>
            <button type="button" onclick="printReport()" style="padding: 8px 16px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                🖨️ Print Assessment Report
            </button>
        </div>
    </div>

    <!-- Copy 1: USER COPY -->
    <div class="copy-section">
        <div class="report-header">
            <img src="../assets/logo/dswdfo5.png" alt="DSWD Logo" class="logo">
            <div class="header-text">Republic of the Philippines</div>
            <div class="header-text"><strong>DEPARTMENT OF SOCIAL WELFARE AND DEVELOPMENT</strong></div>
            <div class="header-text">Field Office No. V</div>
            <div class="header-text">Buraguis, Legazpi City</div>
            
            <div class="title">IT ASSESSMENT REPORT</div>
        </div>
        
        <div class="assessment-statement">
            The undersigned assessed a unit of Equipment from <strong><?php echo htmlspecialchars($assessment['client_name']); ?></strong> of <?php echo htmlspecialchars($assessment['office_name']); ?> Unit on this <strong><?php echo date('j', strtotime($assessment['assessment_date'])); ?><sup><?php echo date('S', strtotime($assessment['assessment_date'])); ?></sup></strong> day of <strong><?php echo date('F Y', strtotime($assessment['assessment_date'])); ?></strong>.
        </div>
        
        <table class="equipment-table">
            <thead>
                <tr>
                    <th style="width: 40%;">EQUIPMENT MODEL</th>
                    <th style="width: 60%;">ASSESSMENT</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipment_list as $equipment): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($equipment['equipment_type']); ?></strong><br>
                        Model: <?php echo htmlspecialchars($equipment['brand'] . ' ' . $equipment['model']); ?><br>
                        <?php echo htmlspecialchars($equipment['model']); ?><br>
                        SN: <?php echo htmlspecialchars($equipment['serial_number']); ?><br>
                        Prop No: <?php echo htmlspecialchars($equipment['property_number']); ?>
                    </td>
                    <td>
                        <strong>Status:</strong> <?php echo htmlspecialchars($equipment['current_status'] ?: 'Unknown'); ?><br><br>
                        <?php if (!empty($equipment['latest_findings']) && $equipment['latest_findings'] !== 'Assessment completed'): ?>
                        <strong>Findings:</strong><br>
                        <?php 
                        $findings = htmlspecialchars($equipment['latest_findings']);
                        $findings_array = explode('.', $findings);
                        foreach ($findings_array as $finding) {
                            $finding = trim($finding);
                            if (!empty($finding) && $finding !== 'Assessment completed') {
                                echo "• " . $finding . "<br>";
                            }
                        }
                        ?>
                        <br>
                        <?php endif; ?>
                        <?php if (!empty($equipment['recommendations'])): ?>
                        <strong>Remarks:</strong><br>
                        <?php echo htmlspecialchars($equipment['recommendations']); ?>
                        <?php endif; ?>
                        <?php if (empty($equipment['latest_findings']) || $equipment['latest_findings'] === 'Assessment completed'): ?>
                        <em>Latest inventory status from database</em>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="signature-section">
            <div class="signature-box">
                <div>Prepared by:</div>
                <div class="signature-line"></div>
                <div><strong><?php echo htmlspecialchars($assessment['assessor_name']); ?></strong></div>
                <div>ICT/RICTMS</div>
            </div>
        </div>
        
        <div class="copy-label">USER COPY</div>
    </div>

    <!-- Copy 2: PROPERTY AND SUPPLY SECTION COPY -->
    <div class="page-break">
        <div class="copy-section">
            <div class="report-header">
                <img src="../assets/logo/dswdfo5.png" alt="DSWD Logo" class="logo">
                <div class="header-text">Republic of the Philippines</div>
                <div class="header-text"><strong>DEPARTMENT OF SOCIAL WELFARE AND DEVELOPMENT</strong></div>
                <div class="header-text">Field Office No. V</div>
                <div class="header-text">Buraguis, Legazpi City</div>
                
                <div class="title">IT ASSESSMENT REPORT</div>
            </div>
            
            <div class="assessment-statement">
                The undersigned assessed a unit of Equipment from <strong><?php echo htmlspecialchars($assessment['client_name']); ?></strong> of <?php echo htmlspecialchars($assessment['office_name']); ?> Unit on this <strong><?php echo date('j', strtotime($assessment['assessment_date'])); ?><sup><?php echo date('S', strtotime($assessment['assessment_date'])); ?></sup></strong> day of <strong><?php echo date('F Y', strtotime($assessment['assessment_date'])); ?></strong>.
            </div>
            
            <table class="equipment-table">
                <thead>
                    <tr>
                        <th style="width: 40%;">EQUIPMENT MODEL</th>
                        <th style="width: 60%;">ASSESSMENT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipment_list as $equipment): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($equipment['equipment_type']); ?></strong><br>
                            Model: <?php echo htmlspecialchars($equipment['brand'] . ' ' . $equipment['model']); ?><br>
                            <?php echo htmlspecialchars($equipment['model']); ?><br>
                            SN: <?php echo htmlspecialchars($equipment['serial_number']); ?><br>
                            Prop No: <?php echo htmlspecialchars($equipment['property_number']); ?>
                        </td>
                        <td>
                            <strong>Status:</strong> <?php echo htmlspecialchars($equipment['current_status']); ?><br><br>
                            <?php if (!empty($equipment['latest_findings'])): ?>
                            <strong>Findings:</strong><br>
                            <?php 
                            $findings = htmlspecialchars($equipment['latest_findings']);
                            $findings_array = explode('.', $findings);
                            foreach ($findings_array as $finding) {
                                $finding = trim($finding);
                                if (!empty($finding)) {
                                    echo "• " . $finding . "<br>";
                                }
                            }
                            ?>
                            <br>
                            <?php endif; ?>
                            <?php if (!empty($equipment['recommendations'])): ?>
                            <strong>Remarks:</strong><br>
                            <?php echo htmlspecialchars($equipment['recommendations']); ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="signature-section">
                <div class="signature-box">
                    <div>Prepared by:</div>
                    <div class="signature-line"></div>
                    <div><strong><?php echo htmlspecialchars($assessment['assessor_name']); ?></strong></div>
                    <div>ICT/RICTMS</div>
                </div>
            </div>
            
            <div class="copy-label">PROPERTY AND SUPPLY SECTION COPY</div>
        </div>
    </div>

    <!-- Copy 3: ICTMS COPY (with client signature) -->
    <div class="page-break">
        <div class="copy-section">
            <div class="report-header">
                <img src="../assets/logo/dswdfo5.png" alt="DSWD Logo" class="logo">
                <div class="header-text">Republic of the Philippines</div>
                <div class="header-text"><strong>DEPARTMENT OF SOCIAL WELFARE AND DEVELOPMENT</strong></div>
                <div class="header-text">Field Office No. V</div>
                <div class="header-text">Buraguis, Legazpi City</div>
                
                <div class="title">IT ASSESSMENT REPORT</div>
            </div>
            
            <div class="assessment-statement">
                The undersigned assessed a unit of Equipment from <strong><?php echo htmlspecialchars($assessment['client_name']); ?></strong> of <?php echo htmlspecialchars($assessment['office_name']); ?> Unit on this <strong><?php echo date('j', strtotime($assessment['assessment_date'])); ?><sup><?php echo date('S', strtotime($assessment['assessment_date'])); ?></sup></strong> day of <strong><?php echo date('F Y', strtotime($assessment['assessment_date'])); ?></strong>.
            </div>
            
            <table class="equipment-table">
                <thead>
                    <tr>
                        <th style="width: 40%;">EQUIPMENT MODEL</th>
                        <th style="width: 60%;">ASSESSMENT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipment_list as $equipment): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($equipment['equipment_type']); ?></strong><br>
                            Model: <?php echo htmlspecialchars($equipment['brand'] . ' ' . $equipment['model']); ?><br>
                            <?php echo htmlspecialchars($equipment['model']); ?><br>
                            SN: <?php echo htmlspecialchars($equipment['serial_number']); ?><br>
                            Prop No: <?php echo htmlspecialchars($equipment['property_number']); ?>
                        </td>
                        <td>
                            <strong>Status:</strong> <?php echo htmlspecialchars($equipment['current_status']); ?><br><br>
                            <?php if (!empty($equipment['latest_findings'])): ?>
                            <strong>Findings:</strong><br>
                            <?php 
                            $findings = htmlspecialchars($equipment['latest_findings']);
                            $findings_array = explode('.', $findings);
                            foreach ($findings_array as $finding) {
                                $finding = trim($finding);
                                if (!empty($finding)) {
                                    echo "• " . $finding . "<br>";
                                }
                            }
                            ?>
                            <br>
                            <?php endif; ?>
                            <?php if (!empty($equipment['recommendations'])): ?>
                            <strong>Remarks:</strong><br>
                            <?php echo htmlspecialchars($equipment['recommendations']); ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="ictms-signature-section">
                <div class="ictms-signature-box">
                    <div>Prepared by:</div>
                    <div class="signature-line"></div>
                    <div><strong><?php echo htmlspecialchars($assessment['assessor_name']); ?></strong></div>
                    <div>ICT/RICTMS</div>
                </div>
                <div class="ictms-signature-box">
                    <div>Received by:</div>
                    <div class="signature-line"></div>
                    <div><strong><?php echo strtoupper(htmlspecialchars($assessment['client_name'])); ?></strong></div>
                    <div><em>(Client Signature Required)</em></div>
                </div>
            </div>
            
            <div class="copy-label">ICTMS COPY</div>
        </div>
    </div>

    <script>
        // Auto-print functionality
        window.addEventListener('load', function() {
            // Check if auto_print parameter is set to true
            const urlParams = new URLSearchParams(window.location.search);
            const autoPrint = urlParams.get('auto_print');
            
            if (autoPrint === 'true') {
                // Show a subtle notification that auto-print is activating
                const notification = document.createElement('div');
                notification.innerHTML = '🖨️ Opening print dialog...';
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background-color: #28a745;
                    color: white;
                    padding: 10px 15px;
                    border-radius: 5px;
                    z-index: 1000;
                    font-size: 14px;
                    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
                `;
                document.body.appendChild(notification);
                
                // Add a small delay to ensure the page is fully rendered
                setTimeout(function() {
                    window.print();
                    // Remove notification after print dialog opens
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.parentNode.removeChild(notification);
                        }
                    }, 3000);
                }, 500);
            }
        });
        
        // Additional print functionality - also trigger print when user presses Ctrl+P
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
        
        // Add a function to manually trigger print with visual feedback
        function printReport() {
            const button = document.querySelector('button[onclick="window.print()"]');
            const originalText = button.innerHTML;
            
            button.innerHTML = '🖨️ Opening print dialog...';
            button.disabled = true;
            
            setTimeout(() => {
                window.print();
                button.innerHTML = originalText;
                button.disabled = false;
            }, 200);
        }
    </script>
</body>
</html>

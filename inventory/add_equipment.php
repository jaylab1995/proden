<?php
// Session configuration (MUST be before session_start())
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

session_start();
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    header('Location: ../login.php');
    exit;
}
$fullName = isset($_SESSION['user']['employee']['full_name']) ? $_SESSION['user']['employee']['full_name'] : '';
$position = isset($_SESSION['user']['employee']['position']['name']) ? $_SESSION['user']['employee']['position']['name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Equipment | DSWD FO5 ICTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&display=swap" rel="stylesheet">
    <style>
        html, body {
            background: #f8fafc;
            font-family: 'Figtree', Arial, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #eee;
        }
        .sidebar .nav-link.active {
            background: #ffa726;
            color: #fff !important;
        }
        .sidebar .nav-link {
            color: #333;
        }
        .sidebar .nav-link:hover {
            background: #ffe0b2;
            color: #ef6c00 !important;
        }
        .header {
            background: #fff;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #eee;
        }
        .material-icons { 
            vertical-align: middle; 
            color: #ef6c00; 
        }
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .btn-primary {
            background-color: #ef6c00;
            border-color: #ef6c00;
        }
        .btn-primary:hover {
            background-color: #ffa726;
            border-color: #ffa726;
        }
        .form-label {
            font-weight: 600;
            color: #374151;
        }
        .form-control:focus, .form-select:focus {
            border-color: #ef6c00;
            box-shadow: 0 0 0 0.25rem rgba(239, 108, 0, 0.25);
        }
        .section-header {
            background: linear-gradient(135deg, #ef6c00, #ffa726);
            color: white;
            padding: 12px 20px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 0;
        }
        @font-face {
            font-family: 'Sulok';
            src: url('../assets/fonts/TD-Sulog.woff2') format('truetype');
        }
        .empowerex {
            font-family: 'Sulok', sans-serif;
            font-size: 1.75rem;
            background: linear-gradient(125deg, #ef6c00, #ffffff, #ef6c00);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: shimmer 2s linear infinite;
        }
        @keyframes shimmer {
            0% {
                background-position: 200% center;
            }
            100% {
                background-position: 0% center;
            }
        }
        .empowerex-footer {
            font-family: 'Sulok', sans-serif;
            background: linear-gradient(125deg, #ef6c00, #ffffff, #ef6c00);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: shimmer 2s linear infinite;
        }
    </style>
</head>
<body>
    <div class="header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="../assets/bear/dswd bear-removebg.png" alt="DSWD Bear" style="height: 48px; margin-right: 16px;">
            <span style="font-size: 1.25rem; font-weight: 400; color: #ef6c00;">Productivity Enablement Team | Equipment Inventory</span>
        </div>
        <?php if ($fullName): ?>
            <div class="text-end" style="min-width: 200px;">
                <div style="font-weight: 600; color: #ef6c00; font-size: 1rem;">
                    Welcome, <?php echo htmlspecialchars($fullName); ?>
                </div>
                <?php if ($position): ?>
                    <div style="font-size: 0.95rem; color: #444; font-weight: 400;">
                        <?php echo htmlspecialchars($position); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <img src="../assets/logo/dswdfo5.png" alt="DSWD FO5 Logo" style="height: 60px;">
                        <div class="empowerex">EMPOWEREX</div>
                        <small class="text-muted">ICTMS Portal</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="index.php">
                                <span class="material-icons me-1">inventory_2</span> Equipment List
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link active" href="add_equipment.php">
                                <span class="material-icons me-1">add_circle</span> Add Equipment
                            </a>
                        </li>
                        
                        <hr>
                     
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="../home/">
                                <span class="material-icons me-1">house</span> Home
                            </a>
                        </li>
                    </ul>
                    
                    <hr>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="../logout.php">
                                <span class="material-icons me-1">logout</span> Logout
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <span class="text-center" style="font-size: 0.700rem; color: #666;">powered by</span>
                    <div class="text-center mb-4">
                        <span class="empowerex-footer">EMPOWEREX</span>
                    </div>
                </div>
            </nav>

            <main class="col-md-10 ms-sm-auto px-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>Add Equipment</h1>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <span class="material-icons">arrow_back</span> Back to Inventory
                    </a>
                </div>

                <form id="equipmentForm" method="POST" action="../api/v1/inventory_add.php">
                    <!-- Basic Information -->
                    <div class="card mb-4">
                        <h5 class="section-header">
                            <span class="material-icons align-middle me-2">info</span>
                            Basic Information
                        </h5>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="site_name" class="form-label">Site Name</label>
                                    <select class="form-select" id="site_name" name="site_name" required>
                                        <option value="">Select Location</option>
                                        <option value="DSWD Field Office V (Rawis)">DSWD Field Office V (Rawis)</option>
                                        <option value="DSWD Field Office V (Buraguis)">DSWD Field Office V (Buraguis)</option>
                                        <option value="KALAHI and SLP RPMO">KALAHI and SLP RPMO</option>
                                        <option value="POO Albay">POO Albay</option>
                                        <option value="SWAD and POO Camarines Sur">SWAD and POO Camarines Sur</option>
                                        <option value="SWAD and POO Camarines Norte">SWAD and POO Camarines Norte</option>
                                        <option value="SWAD and POO Masbate">SWAD and POO Masbate</option>
                                        <option value="SWAD and POO Catanduanes">SWAD and POO Catanduanes</option>
                                        <option value="SWAD and POO Sorsogon">SWAD and POO Sorsogon</option>
                                        <option value="AICS-CIS RPMO">AICS-CIS RPMO</option>
                                        <option value="AICS Satellite Office - Albay">AICS Satellite Office - Albay</option>
                                        <option value="AICS Satellite Office - Iriga City, Camarines Sur">AICS Satellite Office - Iriga City, Camarines Sur</option>
                                        <option value="AICS Satellite Office - Naga City, Camarines Sur">AICS Satellite Office - Naga City, Camarines Sur</option>
                                        <option value="AICS Satellite Office - Tigaon, Camarines Sur">AICS Satellite Office - Tigaon, Camarines Sur</option>
                                        <option value="AICS Satellite Office - Masbate City, Masbate">AICS Satellite Office - Masbate City, Masbate</option>
                                        <option value="AICS Satellite Office - Virac, Catanduanes">AICS Satellite Office - Virac, Catanduanes</option>
                                        <option value="AICS Satellite Office - Irosin, Sorsogon">AICS Satellite Office - Irosin, Sorsogon</option>
                                        <option value="AICS Satellite Office - Sorsogon City, Sorsogon">AICS Satellite Office - Sorsogon City, Sorsogon</option>
                                        <option value="AICS Satellite Office - Daet, Camarines Norte">AICS Satellite Office - Daet, Camarines Norte</option>
                                        <option value="AICS Satellite Office - Labo, Camarines Norte">AICS Satellite Office - Labo, Camarines Norte</option>
                                        <option value="Regional Rehabilitation Center for Youth">Regional Rehabilitation Center for Youth</option>
                                        <option value="Reception and Study Center for Children">Reception and Study Center for Children</option>
                                        <option value="Haven for Women and Girls">Haven for Women and Girls</option>
                                        <option value="Bonot Warehouse">Bonot Warehouse</option>
                                        <option value="Pawa Warehouse">Pawa Warehouse</option>
                                        <option value="Embarcadero de Legazpi">Embarcadero de Legazpi</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="equipment_type" class="form-label">Type of Equipment</label>
                                    <select class="form-select" id="equipment_type" name="equipment_type" required>
                                        <option value="">Select Equipment Type</option>
                                        <option value="Desktop Computer">Desktop Computer</option>
                                        <option value="Laptop">Laptop</option>
                                        <option value="All-in-One PC">All-in-One PC</option>
                                        <option value="Thin Client">Thin Client</option>
                                        <option value="Workstation">Workstation</option>
                                        <option value="Server">Server</option>
                                        <option value="Kiosk">Kiosk</option>
                                        <option value="Monitor">Monitor</option>
                                        <option value="Projector">Projector</option>
                                        <option value="Printer">Printer</option>
                                        <option value="Scanner">Scanner</option>
                                        <option value="UPS">UPS</option>
                                        <option value="Network Equipment">Network Equipment</option>
                                        <option value="Router">Router</option>
                                        <option value="Switch">Switch</option>
                                        <option value="Access Point">Access Point</option>
                                        <option value="Keyboard">Keyboard</option>
                                        <option value="Mouse">Mouse</option>
                                        <option value="Webcam">Webcam</option>
                                        <option value="Microphone">Microphone</option>
                                        <option value="Speaker">Speaker</option>
                                        <option value="Headset">Headset</option>
                                        <option value="External Hard Drive">External Hard Drive</option>
                                        <option value="USB Flash Drive">USB Flash Drive</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="brand" class="form-label">Brand</label>
                                    <input type="text" class="form-control" id="brand" name="brand" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="model" class="form-label">Model</label>
                                    <input type="text" class="form-control" id="model" name="model" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="serial_number" class="form-label">Serial Number</label>
                                    <input type="text" class="form-control" id="serial_number" name="serial_number" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Employee & Assignment -->
                    <div class="card mb-4">
                        <h5 class="section-header">
                            <span class="material-icons align-middle me-2">person</span>
                            Employee & Assignment
                        </h5>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="employee_name" class="form-label">Employee Name</label>
                                    <input type="text" class="form-control" id="employee_name" name="employee_name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="ad_user" class="form-label">AD User</label>
                                    <input type="text" class="form-control" id="ad_user" name="ad_user">
                                </div>
                                <div class="col-md-6">
                                    <label for="position" class="form-label">Position</label>
                                    <input type="text" class="form-control" id="position" name="position" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="program_section" class="form-label">Program/Section</label>
                                    <input type="text" class="form-control" id="program_section" name="program_section" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="division" class="form-label">Division</label>
                                    <select class="form-select" id="division" name="division" required>
                                        <option value="">Select Division</option>
                                        <option value="RICTMS">RICTMS (Regional Information & Communications Technology Management Section)</option>
                                        <option value="Administrative Division">Administrative Division</option>
                                        <option value="Finance Division">Finance Division</option>
                                        <option value="Planning & Research Division">Planning & Research Division</option>
                                        <option value="Social Technology Division">Social Technology Division</option>
                                        <option value="Disaster Response Management Division">Disaster Response Management Division</option>
                                        <option value="Protective Services Division">Protective Services Division</option>
                                        <option value="Regional Director's Office">Regional Director's Office</option>
                                        <option value="Assistant Regional Director's Office">Assistant Regional Director's Office</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="device_custodian" class="form-label">Device Custodian</label>
                                    <input type="text" class="form-control" id="device_custodian" name="device_custodian" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Technical Specifications -->
                    <div class="card mb-4">
                        <h5 class="section-header">
                            <span class="material-icons align-middle me-2">memory</span>
                            Technical Specifications
                        </h5>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="computer_hostname" class="form-label">Computer/Hostname</label>
                                    <input type="text" class="form-control" id="computer_hostname" name="computer_hostname">
                                </div>
                                <div class="col-md-6">
                                    <label for="operating_system" class="form-label">Operating System</label>
                                    <input type="text" class="form-control" id="operating_system" name="operating_system">
                                </div>
                                <div class="col-md-6">
                                    <label for="processor" class="form-label">Processor</label>
                                    <input type="text" class="form-control" id="processor" name="processor">
                                </div>
                                <div class="col-md-6">
                                    <label for="ram_gb" class="form-label">RAM (GB)</label>
                                    <input type="number" class="form-control" id="ram_gb" name="ram_gb" min="1" max="512">
                                </div>
                                <div class="col-md-6">
                                    <label for="lan_mac_address" class="form-label">LAN Mac Address</label>
                                    <input type="text" class="form-control" id="lan_mac_address" name="lan_mac_address" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$">
                                </div>
                                <div class="col-md-6">
                                    <label for="wireless_mac_address" class="form-label">Wireless Mac Address</label>
                                    <input type="text" class="form-control" id="wireless_mac_address" name="wireless_mac_address" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$">
                                </div>
                                <div class="col-md-6">
                                    <label for="domain_name" class="form-label">Domain Name</label>
                                    <input type="text" class="form-control" id="domain_name" name="domain_name">
                                </div>
                                <div class="col-md-6">
                                    <label for="administration_type" class="form-label">Administration Type</label>
                                    <select class="form-select" id="administration_type" name="administration_type">
                                        <option value="">Select Type</option>
                                        <option value="Domain Admin">Domain Admin</option>
                                        <option value="Local Admin">Local Admin</option>
                                        <option value="Standard User">Standard User</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acquisition & Property Details -->
                    <div class="card mb-4">
                        <h5 class="section-header">
                            <span class="material-icons align-middle me-2">receipt_long</span>
                            Acquisition & Property Details
                        </h5>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="acquisition_type" class="form-label">Acquisition Type</label>
                                    <select class="form-select" id="acquisition_type" name="acquisition_type" required>
                                        <option value="">Select Acquisition Type</option>
                                        <option value="Procurement">Procurement</option>
                                        <option value="Donation">Donation</option>
                                        <option value="Transfer">Transfer</option>
                                        <option value="Lease">Lease</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="date_acquisition" class="form-label">Date of Acquisition</label>
                                    <input type="date" class="form-control" id="date_acquisition" name="date_acquisition" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="property_number" class="form-label">Property Number</label>
                                    <input type="text" class="form-control" id="property_number" name="property_number" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="recorded_by" class="form-label">Recorded by</label>
                                    <input type="text" class="form-control" id="recorded_by" name="recorded_by" value="<?php echo htmlspecialchars($fullName); ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security & Software -->
                    <div class="card mb-4">
                        <h5 class="section-header">
                            <span class="material-icons align-middle me-2">security</span>
                            Security & Software
                        </h5>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="with_xdr" name="with_xdr" value="1">
                                        <label class="form-check-label" for="with_xdr">
                                            With XDR (Extended Detection and Response)
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="with_naming_convention" name="with_naming_convention" value="1">
                                        <label class="form-check-label" for="with_naming_convention">
                                            With Naming Convention
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="os_update" name="os_update" value="1">
                                        <label class="form-check-label" for="os_update">
                                            Operating System Updated
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="office_product_key" class="form-label">Office Product Key</label>
                                    <input type="text" class="form-control" id="office_product_key" name="office_product_key">
                                </div>
                                <div class="col-md-6">
                                    <label for="office_email_account" class="form-label">Office Email Account</label>
                                    <input type="email" class="form-control" id="office_email_account" name="office_email_account">
                                </div>
                                <div class="col-md-6">
                                    <label for="endpoint_security" class="form-label">End-point Security</label>
                                    <input type="text" class="form-control" id="endpoint_security" name="endpoint_security">
                                </div>
                                <div class="col-md-6">
                                    <label for="os_product_key" class="form-label">OS Product Key</label>
                                    <input type="text" class="form-control" id="os_product_key" name="os_product_key">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status & Assessment -->
                    <div class="card mb-4">
                        <h5 class="section-header">
                            <span class="material-icons align-middle me-2">health_and_safety</span>
                            Status & Assessment
                        </h5>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="Serviceable">Serviceable</option>
                                        <option value="Unserviceable">Unserviceable</option>
                                        <option value="For Repair">For Repair</option>
                                        <option value="For Disposal">For Disposal</option>
                                        <option value="Missing">Missing</option>
                                        <option value="Under Maintenance">Under Maintenance</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="recent_assessment_date" class="form-label">Most Recent Assessment Date</label>
                                    <input type="date" class="form-control" id="recent_assessment_date" name="recent_assessment_date">
                                </div>
                                <div class="col-md-6">
                                    <label for="assessment_conducted_by" class="form-label">Assessment Conducted by</label>
                                    <input type="text" class="form-control" id="assessment_conducted_by" name="assessment_conducted_by">
                                </div>
                                <div class="col-md-6">
                                    <label for="assessment_attachment" class="form-label">Assessment Attachment</label>
                                    <input type="text" class="form-control" id="assessment_attachment" name="assessment_attachment" placeholder="Attachment filename or reference">
                                </div>
                                <div class="col-md-12">
                                    <label for="findings" class="form-label">Findings</label>
                                    <textarea class="form-control" id="findings" name="findings" rows="3"></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label for="assessment_remarks" class="form-label">Assessment Remarks</label>
                                    <textarea class="form-control" id="assessment_remarks" name="assessment_remarks" rows="3"></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label for="remarks" class="form-label">General Remarks</label>
                                    <textarea class="form-control" id="remarks" name="remarks" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mb-4">
                        <button type="button" class="btn btn-secondary me-2" onclick="window.location.href='index.php'">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="material-icons align-middle me-1">save</span>
                            Save Equipment
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#equipmentForm').on('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                $.ajax({
                    url: '../api/v1/inventory_add.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            alert('Equipment added successfully!');
                            window.location.href = 'index.php';
                        } else {
                            alert('Error: ' + (response.message || 'Unknown error occurred'));
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error adding equipment: ' + error);
                    }
                });
            });
        });
    </script>

    <footer class="text-center text-muted py-3 small">
        &copy; <?php echo date('Y'); ?> DSWD FO5 ICTMS Productivity Enablement Team | Empowered by 
        <span class="empowerex-footer">EMPOWEREX</span>
    </footer>
</body>
</html>

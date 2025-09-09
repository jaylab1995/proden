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
    <title>Equipment Inventory | DSWD FO5 ICTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-serviceable {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-unserviceable {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status-for-repair {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .status-for-disposal {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status-missing {
            background-color: #e2e3e5;
            color: #383d41;
            border: 1px solid #d6d8db;
        }
        .status-under-maintenance {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .table-responsive {
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .dataTables_wrapper .dataTables_processing {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #ef6c00;
            border-radius: 8px;
            color: #ef6c00;
            font-weight: 600;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #dee2e6;
            border-radius: 6px;
            padding: 8px 12px;
            transition: border-color 0.3s ease;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #ef6c00;
            box-shadow: 0 0 0 0.25rem rgba(239, 108, 0, 0.25);
        }
        .table th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #ef6c00;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        .table td {
            vertical-align: middle;
            font-size: 0.9rem;
        }
        .btn-link {
            color: #ef6c00;
            text-decoration: none;
        }
        .btn-link:hover {
            color: #e65100;
        }
        /* Fixed columns styling */
        table.dataTable.fixedColumns-left tbody tr td.dtfc-fixed-left {
            background-color: #f8f9fa;
        }
        table.dataTable.fixedColumns-left thead tr th.dtfc-fixed-left {
            background-color: #e9ecef;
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
                            <a class="nav-link active" href="index.php">
                                <span class="material-icons me-1">inventory_2</span> Equipment List
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="add_equipment.php">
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
                    <h1>Equipment Inventory</h1>
                    <div>
                        <button class="btn btn-outline-secondary me-2">
                            <span class="material-icons">file_download</span> Export
                        </button>
                        <a href="add_equipment.php" class="btn btn-primary">
                            <span class="material-icons">add</span> Add Equipment
                        </a>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="equipmentTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Date Entered</th>
                                        <th>Site Name</th>
                                        <th>Employee Name</th>
                                        <th>AD User</th>
                                        <th>Position</th>
                                        <th>Program/Section</th>
                                        <th>Computer/Hostname</th>
                                        <th>Type of Equipment</th>
                                        <th>Acquisition Type</th>
                                        <th>Operating System</th>
                                        <th>Administration Type</th>
                                        <th>With XDR</th>
                                        <th>Device Custodian</th>
                                        <th>Remarks</th>
                                        <th>Date of Acquisition</th>
                                        <th>Serial Number</th>
                                        <th>LAN Mac Address</th>
                                        <th>Wireless Mac Address</th>
                                        <th>Date Modified</th>
                                        <th>With Naming Convention</th>
                                        <th>Operating System Update</th>
                                        <th>Property Number</th>
                                        <th>Division</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Domain Name</th>
                                        <th>Processor</th>
                                        <th>RAM (GB)</th>
                                        <th>Office Product Key</th>
                                        <th>Office Email Account</th>
                                        <th>End-point Security</th>
                                        <th>OS Product Key</th>
                                        <th>Recorded by</th>
                                        <th>Most Recent Assessment Date</th>
                                        <th>Assessment Conducted by</th>
                                        <th>Status</th>
                                        <th>Findings</th>
                                        <th>Assessment Attachment</th>
                                        <th>Assessment Remarks</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded via DataTable AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Detailed View Modal -->
                <div class="modal fade" id="viewEquipmentModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-light">
                                <h5 class="modal-title">Equipment Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3">
                                    <!-- Basic Information -->
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0"><span class="material-icons align-middle me-1">info</span> Basic Information</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Category</label>
                                                        <div class="fw-bold" id="modalBasicCategory">Desktop Computer</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Sub-Category</label>
                                                        <div class="fw-bold" id="modalBasicSubCategory">Workstation</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Brand</label>
                                                        <div class="fw-bold" id="modalBasicBrand">Dell</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Model</label>
                                                        <div class="fw-bold" id="modalBasicModel">OptiPlex 7090</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Identification -->
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0"><span class="material-icons align-middle me-1">badge</span> Identification</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label text-muted">Property Number</label>
                                                        <div class="fw-bold" id="modalPropertyNumber">2023-PC-001</div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label text-muted">Serial Number</label>
                                                        <div class="fw-bold" id="modalSerialNumber">XYZ123456</div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label text-muted">MAC Address</label>
                                                        <div class="fw-bold" id="modalMacAddress">00:1B:44:11:3A:B7</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Specifications -->
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0"><span class="material-icons align-middle me-1">memory</span> Specifications</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Processor</label>
                                                        <div class="fw-bold" id="modalProcessor">Intel Core i7-11700 @ 2.50GHz</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Memory (RAM)</label>
                                                        <div class="fw-bold" id="modalMemory">16GB DDR4</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Storage</label>
                                                        <div class="fw-bold" id="modalStorage">512GB SSD + 1TB HDD</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Operating System</label>
                                                        <div class="fw-bold" id="modalOperatingSystem">Windows 10 Pro 64-bit</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Assignment & Location -->
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0"><span class="material-icons align-middle me-1">person_pin_circle</span> Assignment & Location</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Assigned To</label>
                                                        <div class="fw-bold" id="modalAssignedTo">Christian A. Jaquilmo</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Position</label>
                                                        <div class="fw-bold" id="modalPosition">ITO I</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Office Name/Division</label>
                                                        <div class="fw-bold" id="modalOfficeName">RICTMS (Regional Information & Communications Technology Management Section)</div>
                                                        <small class="text-muted">Auto-populated from equipment data</small>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Office Location</label>
                                                        <div class="fw-bold" id="modalOfficeLocation">DSWD Field Office V (Rawis)</div>
                                                        <small class="text-muted">Auto-populated from equipment data</small>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Location</label>
                                                        <div class="fw-bold" id="modalLocation">RICTMS Office</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted">Floor/Room</label>
                                                        <div class="fw-bold" id="modalFloorRoom">2nd Floor, Room 201</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status & Condition -->
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0"><span class="material-icons align-middle me-1">health_and_safety</span> Status & Condition</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label text-muted">Status</label>
                                                        <div id="modalStatus"><span class="status-badge status-serviceable">Serviceable</span></div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label text-muted">Warranty Until</label>
                                                        <div class="fw-bold" id="modalWarranty">2026-07-29</div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label text-muted">Last Maintenance</label>
                                                        <div class="fw-bold" id="modalLastMaintenance">2025-01-15</div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label text-muted">Notes/Remarks</label>
                                                        <div class="fw-bold" id="modalRemarks">Regular maintenance performed. All components working properly.</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Procurement Details -->
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0"><span class="material-icons align-middle me-1">receipt_long</span> Procurement Details</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label text-muted">Purchase Date</label>
                                                        <div class="fw-bold">2023-07-29</div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label text-muted">Supplier</label>
                                                        <div class="fw-bold">ABC Supplies</div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label text-muted">Cost</label>
                                                        <div class="fw-bold">₱45,000.00</div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label text-muted">Payment Terms</label>
                                                        <div class="fw-bold">30% upfront, 70% upon delivery</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>equipment:"
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#equipmentTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '../api/v1/inventory_view.php',
                    type: 'POST',
                    error: function(xhr, error, code) {
                        console.log('DataTable Ajax Error:');
                        console.log('Status:', xhr.status);
                        console.log('Response:', xhr.responseText);
                        console.log('Error:', error);
                        console.log('Code:', code);
                        
                        // Show user-friendly error
                        alert('Error loading inventory data. Please check the console for details.');
                    }
                },
                pageLength: 25,
                order: [[0, 'desc']],
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    leftColumns: 3
                },
                columns: [
                    { data: 'no', width: '50px' },
                    { data: 'date_entered', width: '100px' },
                    { data: 'site_name', width: '120px' },
                    { data: 'employee_name', width: '150px' },
                    { data: 'ad_user', width: '100px' },
                    { data: 'position', width: '120px' },
                    { data: 'program_section', width: '120px' },
                    { data: 'computer_hostname', width: '150px' },
                    { data: 'equipment_type', width: '120px' },
                    { data: 'acquisition_type', width: '120px' },
                    { data: 'operating_system', width: '150px' },
                    { data: 'administration_type', width: '120px' },
                    { data: 'with_xdr', width: '80px' },
                    { data: 'device_custodian', width: '150px' },
                    { data: 'remarks', width: '200px' },
                    { data: 'date_acquisition', width: '100px' },
                    { data: 'serial_number', width: '150px' },
                    { data: 'lan_mac_address', width: '150px' },
                    { data: 'wireless_mac_address', width: '150px' },
                    { data: 'date_modified', width: '100px' },
                    { data: 'with_naming_convention', width: '120px' },
                    { data: 'os_update', width: '120px' },
                    { data: 'property_number', width: '120px' },
                    { data: 'division', width: '120px' },
                    { data: 'brand', width: '100px' },
                    { data: 'model', width: '150px' },
                    { data: 'domain_name', width: '150px' },
                    { data: 'processor', width: '200px' },
                    { data: 'ram_gb', width: '80px' },
                    { data: 'office_product_key', width: '200px' },
                    { data: 'office_email_account', width: '180px' },
                    { data: 'endpoint_security', width: '150px' },
                    { data: 'os_product_key', width: '200px' },
                    { data: 'recorded_by', width: '150px' },
                    { data: 'recent_assessment_date', width: '120px' },
                    { data: 'assessment_conducted_by', width: '150px' },
                    { 
                        data: 'status',
                        width: '100px',
                        render: function(data, type, row) {
                            if (type === 'display') {
                                var statusClass = 'status-' + data.toLowerCase().replace(/\s+/g, '-');
                                var statusText = data.charAt(0).toUpperCase() + data.slice(1).toLowerCase();
                                return '<span class="status-badge ' + statusClass + '">' + statusText + '</span>';
                            }
                            return data;
                        }
                    },
                    { data: 'findings', width: '200px' },
                    { data: 'assessment_attachment', width: '150px' },
                    { data: 'assessment_remarks', width: '200px' },
                    { 
                        data: null,
                        width: '120px',
                        orderable: false,
                        render: function(data, type, row) {
                            return '<button class="btn btn-sm btn-link" title="View Details" onclick="viewEquipment(' + row.id + ')">' +
                                   '<span class="material-icons">visibility</span></button>' +
                                   '<button class="btn btn-sm btn-link" title="Edit" onclick="editEquipment(' + row.id + ')">' +
                                   '<span class="material-icons">edit</span></button>' +
                                   '<button class="btn btn-sm btn-link text-danger" title="Delete" onclick="deleteEquipment(' + row.id + ')">' +
                                   '<span class="material-icons">delete</span></button>';
                        }
                    }
                ],
                language: {
                    search: "Search equipment:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ equipment",
                    infoEmpty: "No equipment found",
                    infoFiltered: "(filtered from _MAX_ total equipment)",
                    processing: "Loading equipment data...",
                    zeroRecords: "No matching equipment found"
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
            });
        });

        function viewEquipment(id) {
            // Fetch equipment details and show modal
            fetch('../api/v1/equipment_details.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ equipment_ids: [id] })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    const equipment = data.data[0];
                    
                    // Map database division values to display names
                    const divisionMapping = {
                        'RICTMS': 'RICTMS (Regional Information & Communications Technology Management Section)',
                        'ICTMS': 'RICTMS (Regional Information & Communications Technology Management Section)',
                        'Admin': 'Administrative Division',
                        'Administrative': 'Administrative Division',
                        'Administrative Division': 'Administrative Division',
                        'Finance': 'Finance Division',
                        'Finance Division': 'Finance Division',
                        'Planning': 'Planning & Research Division',
                        'Planning & Research': 'Planning & Research Division',
                        'Planning & Research Division': 'Planning & Research Division',
                        'Social Technology': 'Social Technology Division',
                        'Social Technology Division': 'Social Technology Division',
                        'Disaster Response': 'Disaster Response Management Division',
                        'Disaster Response Management': 'Disaster Response Management Division',
                        'Disaster Response Management Division': 'Disaster Response Management Division',
                        'Protective Services': 'Protective Services Division',
                        'Protective Services Division': 'Protective Services Division',
                        'Regional Director': 'Regional Director\'s Office',
                        'Regional Director\'s Office': 'Regional Director\'s Office',
                        'Assistant Regional Director': 'Assistant Regional Director\'s Office',
                        'Assistant Regional Director\'s Office': 'Assistant Regional Director\'s Office',
                        'Operations': 'Administrative Division'
                    };
                    
                    // Map site names to full office locations
                    const locationMapping = {
                        'DSWD Field Office V (Rawis)': 'DSWD Field Office V (Rawis)',
                        'DSWD Field Office V (Buraguis)': 'DSWD Field Office V (Buraguis)',
                        'KALAHI and SLP RPMO': 'KALAHI and SLP RPMO',
                        'POO Albay': 'POO Albay',
                        'SWAD and POO Camarines Sur': 'SWAD and POO Camarines Sur',
                        'SWAD and POO Camarines Norte': 'SWAD and POO Camarines Norte',
                        'SWAD and POO Masbate': 'SWAD and POO Masbate',
                        'SWAD and POO Catanduanes': 'SWAD and POO Catanduanes',
                        'SWAD and POO Sorsogon': 'SWAD and POO Sorsogon',
                        'AICS-CIS RPMO': 'AICS-CIS RPMO',
                        'AICS Satellite Office - Albay': 'AICS Satellite Office - Albay',
                        'AICS Satellite Office - Iriga City, Camarines Sur': 'AICS Satellite Office - Iriga City, Camarines Sur',
                        'AICS Satellite Office - Naga City, Camarines Sur': 'AICS Satellite Office - Naga City, Camarines Sur',
                        'AICS Satellite Office - Tigaon, Camarines Sur': 'AICS Satellite Office - Tigaon, Camarines Sur',
                        'AICS Satellite Office - Masbate City, Masbate': 'AICS Satellite Office - Masbate City, Masbate',
                        'AICS Satellite Office - Virac, Catanduanes': 'AICS Satellite Office - Virac, Catanduanes',
                        'AICS Satellite Office - Irosin, Sorsogon': 'AICS Satellite Office - Irosin, Sorsogon',
                        'AICS Satellite Office - Sorsogon City, Sorsogon': 'AICS Satellite Office - Sorsogon City, Sorsogon',
                        'AICS Satellite Office - Daet, Camarines Norte': 'AICS Satellite Office - Daet, Camarines Norte',
                        'AICS Satellite Office - Labo, Camarines Norte': 'AICS Satellite Office - Labo, Camarines Norte'
                    };
                    
                    // Update modal fields
                    $('#modalAssignedTo').text(equipment.employee_name || 'N/A');
                    $('#modalPosition').text(equipment.position || 'N/A');
                    
                    // Update basic information section
                    $('#modalBasicCategory').text(equipment.equipment_type || 'N/A');
                    $('#modalBasicBrand').text(equipment.brand || 'N/A');
                    $('#modalBasicModel').text(equipment.model || 'N/A');
                    
                    // Update identification section
                    $('#modalPropertyNumber').text(equipment.property_number || 'N/A');
                    $('#modalSerialNumber').text(equipment.serial_number || 'N/A');
                    $('#modalMacAddress').text(equipment.lan_mac_address || equipment.wireless_mac_address || 'N/A');
                    
                    // Update specifications section
                    $('#modalProcessor').text(equipment.processor || 'N/A');
                    $('#modalMemory').text(equipment.ram_gb ? `${equipment.ram_gb}GB` : 'N/A');
                    $('#modalOperatingSystem').text(equipment.operating_system || 'N/A');
                    
                    // Map and set office name/division
                    const mappedDivision = divisionMapping[equipment.division] || equipment.division || 'N/A';
                    $('#modalOfficeName').text(mappedDivision);
                    
                    // Map and set office location
                    const mappedLocation = locationMapping[equipment.site_name] || equipment.site_name || 'N/A';
                    $('#modalOfficeLocation').text(mappedLocation);
                    
                    $('#modalLocation').text(equipment.site_name || 'N/A');
                    $('#modalFloorRoom').text(equipment.floor_room || 'N/A');
                    
                    // Update status
                    const statusClass = 'status-' + (equipment.status || 'unknown').toLowerCase().replace(/\s+/g, '-');
                    const statusText = equipment.status ? equipment.status.charAt(0).toUpperCase() + equipment.status.slice(1).toLowerCase() : 'Unknown';
                    $('#modalStatus').html(`<span class="status-badge ${statusClass}">${statusText}</span>`);
                    
                    // Update other fields
                    $('#modalRemarks').text(equipment.remarks || 'No remarks available');
                    
                    // Show the modal
                    const modal = new bootstrap.Modal(document.getElementById('viewEquipmentModal'));
                    modal.show();
                } else {
                    alert('Failed to load equipment details');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading equipment details');
            });
        }

        function editEquipment(id) {
            // Implementation for editing equipment
            console.log('Edit equipment ID:', id);
        }

        function deleteEquipment(id) {
            // Implementation for deleting equipment
            if (confirm('Are you sure you want to delete this equipment?')) {
                console.log('Delete equipment ID:', id);
            }
        }
    </script>
    
    <footer class="text-center text-muted py-3 small">
        &copy; <?php echo date('Y'); ?> DSWD FO5 ICTMS Productivity Enablement Team | Empowered by 
        <span class="empowerex-footer">EMPOWEREX</span>
    </footer>
</body>
</html>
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
$userId = isset($_SESSION['user']['employee']['id']) ? $_SESSION['user']['employee']['id'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Assessment | Productivity Enablement Team | DSWD FO5 ICTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&display=swap" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'Sulok';
            src: url('../assets/fonts/TD-Sulog.woff2') format('truetype');
        }
        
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
        .material-icons { 
            vertical-align: middle; 
            color: #ef6c00; 
        }
        .header {
            background: #fff;
            color: #ef6c00;
            padding: 1rem 1.5rem;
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
            background: #ef6c00;
            color: white;
            padding: 12px 20px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 0;
        }
        .equipment-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
        }
        .equipment-card.selected {
            border-color: #ef6c00;
            background-color: #fff7ed;
        }
        .equipment-card:hover {
            border-color: #ffa726;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .status-serviceable {
            background-color: #d4edda;
            color: #155724;
        }
        .status-unserviceable {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-for-repair {
            background-color: #fff3cd;
            color: #856404;
        }
        .step-indicator {
            display: inline-block;
            padding: 15px 0;
            position: relative;
            transition: all 0.3s ease;
        }
        .step-number {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e5e7eb, #d1d5db);
            color: #6b7280;
            font-weight: 700;
            text-align: center;
            font-size: 0.9rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }
        .step-indicator.active .step-number {
            background: linear-gradient(135deg, #ef6c00, #ff8f00);
            color: white;
            border-color: #ef6c00;
            box-shadow: 0 4px 12px rgba(239, 108, 0, 0.3);
            transform: scale(1.1);
        }
        .step-indicator.completed .step-number {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border-color: #10b981;
        }
        .step-title {
            margin-top: 8px;
            font-size: 0.8rem;
            color: #6b7280;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .step-indicator.active .step-title {
            color: #ef6c00;
            font-weight: 700;
            font-size: 0.85rem;
        }
        .step-indicator.completed .step-title {
            color: #10b981;
            font-weight: 600;
        }
        .step-description {
            margin-top: 4px;
            font-size: 0.7rem;
            color: #9ca3af;
            line-height: 1.2;
        }
        .step-indicator.active .step-description {
            color: #f97316;
        }
        .step-indicator.completed .step-description {
            color: #059669;
        }
        /* Step connector lines */
        .step-indicator:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 35px;
            left: calc(100% - 10px);
            width: calc(100% + 20px);
            height: 3px;
            background: linear-gradient(90deg, #e5e7eb, #d1d5db);
            z-index: 1;
        }
        .step-indicator.completed:not(:last-child)::after {
            background: linear-gradient(90deg, #10b981, #059669);
        }
        .step-indicator.active:not(:last-child)::after {
            background: linear-gradient(90deg, #ef6c00, #ff8f00);
        }
        .text-primary {
            color: #ef6c00 !important;
        }
        .form-check-input:checked {
            background-color: #ef6c00;
            border-color: #ef6c00;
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
        
        /* Enhanced Bulk Mode Switch */
        .bulk-switch {
            transform: scale(1.3);
        }
        .bulk-switch:checked {
            background-color: #ef6c00 !important;
            border-color: #ef6c00 !important;
            box-shadow: 0 0 10px rgba(239, 108, 0, 0.3);
        }
        .bulk-mode-card {
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        .bulk-mode-card.active {
            border-color: #ef6c00;
            background: linear-gradient(135deg, #fff7ed, #ffedd5);
            box-shadow: 0 4px 12px rgba(239, 108, 0, 0.1);
        }
        .bulk-filters-container {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-top: 15px;
        }
        .filter-label {
            font-weight: 600;
            color: #374151;
            font-size: 0.875rem;
            margin-bottom: 5px;
        }
        .bulk-toggle-label {
            font-weight: 600;
            font-size: 1.1rem;
            color: #ef6c00;
        }
        .help-icon {
            transition: all 0.2s ease;
        }
        .help-icon:hover {
            color: #ef6c00 !important;
            transform: scale(1.1);
        }
        /* Custom tooltip styling */
        .tooltip .tooltip-inner {
            background-color: #2d3748;
            color: white;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.85rem;
            max-width: 250px;
        }
        .tooltip .tooltip-arrow {
            border-top-color: #2d3748;
        }
    </style>
</head>
<body>
    <div class="header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="../assets/bear/dswd bear-removebg.png" alt="DSWD Bear" style="height: 48px; margin-right: 16px;">
            <span style="font-size: 1.25rem; font-weight: 400; color: #ef6c00;">Productivity Enablement Team | IT Assessment</span>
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
                            <a class="nav-link active" href="add_assessment.php">
                                <span class="material-icons me-1">add</span> Add Assessment
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="myassessment.php">
                                <span class="material-icons me-1">assignment</span> My Assessment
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
                    <h1>Add IT Assessment</h1>
                    <a href="myassessment.php" class="btn btn-outline-secondary">
                        <span class="material-icons">arrow_back</span> Back to Assessments
                    </a>
                </div>

                <!-- Enhanced Bulk Assessment Mode Toggle -->
                <div class="card mb-4 bulk-mode-card" id="bulkModeCard">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <h6 class="mb-0 d-flex align-items-center">
                                    <span class="material-icons me-2" style="color: #ef6c00;">layers</span>
                                    Assessment Mode
                                </h6>
                                <span class="material-icons ms-2 text-muted help-icon" 
                                      style="font-size: 18px; cursor: help;" 
                                      data-bs-toggle="tooltip" 
                                      data-bs-placement="top" 
                                      data-bs-html="true"
                                      title="<div class='text-start'><strong>Assessment Modes:</strong><br/><span class='material-icons' style='font-size: 14px; vertical-align: middle;'>person</span> <strong>Single:</strong> Assess one equipment at a time<br/><span class='material-icons' style='font-size: 14px; vertical-align: middle;'>group</span> <strong>Bulk:</strong> Assess multiple equipment together</div>">
                                    help_outline
                                </span>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input bulk-switch" type="checkbox" id="bulkAssessmentMode">
                                <label class="form-check-label bulk-toggle-label" for="bulkAssessmentMode">
                                    <span id="toggleText">Bulk Mode</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Info -->
                <div class="card mb-4">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="d-flex align-items-center">
                                <span class="material-icons me-2" style="color: #ef6c00;">search</span>
                                <span class="fw-bold" style="color: #ef6c00;">Step 1:</span>
                                <span class="ms-2">Search and Select Equipment</span>
                            </div>
                            <div class="mx-4 text-muted">→</div>
                            <div class="d-flex align-items-center text-muted">
                                <span class="material-icons me-2">info</span>
                                <span>Step 2: Assessment Details (Modal)</span>
                            </div>
                            <div class="mx-4 text-muted">→</div>
                            <div class="d-flex align-items-center text-muted">
                                <span class="material-icons me-2">assessment</span>
                                <span>Step 3: Equipment Assessment (Modal)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 1: Equipment Search -->
                <div class="step-content" id="step1">
                    <div class="card mb-4">
                        <h5 class="section-header">
                            <span class="material-icons align-middle me-2">search</span>
                            Search Equipment from Inventory
                        </h5>
                        <div class="card-body">
                            <div class="alert alert-info" id="normalModeInfo">
                                <span class="material-icons me-2">info</span>
                                <strong>Search for equipment from inventory.</strong> Client info will auto-populate.
                            </div>
                            
                            <div class="alert alert-success" id="bulkModeInfo" style="display: none;">
                                <span class="material-icons me-2">groups</span>
                                <strong>Bulk Mode:</strong> Select multiple equipment for group assessment.
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="equipmentSearch" placeholder="Search by property number, serial number, employee name, or equipment type...">
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-outline-primary" onclick="searchEquipment()">
                                        <span class="material-icons">search</span> Search
                                    </button>
                                    <button type="button" class="btn btn-outline-success" onclick="openAddEquipmentModal()">
                                        <span class="material-icons">add</span> Add to Inventory
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Enhanced Bulk Search Filters -->
                            <div id="bulkSearchFilters" style="display: none;">
                                <div class="bulk-filters-container">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="material-icons me-2" style="color: #ef6c00;">filter_list</span>
                                        <h6 class="mb-0" style="color: #ef6c00; font-weight: 600;">Bulk Search Filters</h6>
                                        <span class="badge bg-primary ms-auto" id="selectedCountBadge" style="background-color: #ef6c00 !important;">
                                            <span id="selectedCount">0</span> selected
                                        </span>
                                    </div>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="filter-label">Filter by Employee</label>
                                            <input type="text" class="form-control" id="filterEmployee" placeholder="Enter employee name...">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="filter-label">Filter by Location</label>
                                            <select class="form-select" id="filterLocation">
                                                <option value="">All Locations</option>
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
                                                <option value="AICS Satellite Office - Daet, Camarines Norte">AICS Satellite Office - Daet, Camarines Norte</option>
                                                <option value="AICS Satellite Office - Masbate City, Masbate">AICS Satellite Office - Masbate City, Masbate</option>
                                                <option value="AICS Satellite Office - Virac, Catanduanes">AICS Satellite Office - Virac, Catanduanes</option>
                                                <option value="AICS Satellite Office - Sorsogon City, Sorsogon">AICS Satellite Office - Sorsogon City, Sorsogon</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="filter-label">Filter by Equipment Type</label>
                                            <select class="form-select" id="filterEquipmentType">
                                                <option value="">All Equipment</option>
                                                <option value="Desktop Computer">Desktop</option>
                                                <option value="Laptop">Laptop</option>
                                                <option value="Monitor">Monitor</option>
                                                <option value="Printer">Printer</option>
                                                <option value="Scanner">Scanner</option>
                                                <option value="Network Equipment">Network</option>
                                                <option value="Server">Server</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3" style="border-top: 1px solid #e2e8f0;">
                                        <div>
                                            <button type="button" class="btn btn-primary me-2" onclick="applyBulkFilters()">
                                                <span class="material-icons me-1" style="font-size: 16px;">search</span> Apply Filters
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" onclick="clearBulkFilters()">
                                                <span class="material-icons me-1" style="font-size: 16px;">clear</span> Clear
                                            </button>
                                        </div>
                                        <small class="text-muted">
                                            <span class="material-icons me-1" style="font-size: 14px;">info</span>
                                            Use filters to narrow down equipment selection
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div id="equipmentResults">
                                <div class="text-center py-4">
                                    <span class="material-icons" style="font-size: 48px; color: #ddd;">inventory_2</span>
                                    <p class="text-muted mt-2">Use the search above to find equipment from inventory.</p>
                                    <p class="text-muted">If equipment is not found, add it to inventory first.</p>
                                </div>
                            </div>
                            
                            <div class="text-end mt-4">
                                <button type="button" class="btn btn-primary" id="proceedToDetails" onclick="openAssessmentDetailsModal()" disabled>
                                    <span class="material-icons">info</span> Configure Assessment Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <!-- Assessment Details Modal -->
    <div class="modal fade" id="assessmentDetailsModal" tabindex="-1" aria-labelledby="assessmentDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #ef6c00; color: white;">
                    <h5 class="modal-title" id="assessmentDetailsModalLabel">
                        <span class="material-icons align-middle me-2">info</span>
                        Assessment Information
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success d-flex align-items-center mb-3">
                        <span class="material-icons me-2">check_circle</span>
                        <div>
                            <strong>Selected Equipment:</strong>
                            <span id="modalSelectedEquipmentSummary">Equipment information will appear here</span>
                        </div>
                    </div>
                    
                    <!-- Clients Involved Summary -->
                    <div class="alert alert-info d-flex align-items-center mb-3" id="modalClientsSummary" style="display: none;">
                        <span class="material-icons me-2">people</span>
                        <div>
                            <strong>Clients Involved in Assessment:</strong>
                            <span id="modalClientsList"></span>
                            <br><small class="text-muted">These client names will be included in the printed assessment report.</small>
                        </div>
                    </div>
                    
                    <form id="modalAssessmentForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="modal_assessment_date" class="form-label">Assessment Date</label>
                                <input type="date" class="form-control" id="modal_assessment_date" name="assessment_date" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="modal_assessment_type" class="form-label">Assessment Type</label>
                                <select class="form-select" id="modal_assessment_type" name="assessment_type" required>
                                    <option value="">Select Assessment Type</option>
                                    <option value="Initial">Initial Assessment</option>
                                    <option value="Follow-up">Follow-up Assessment</option>
                                    <option value="Periodic">Periodic Assessment</option>
                                    <option value="Emergency">Emergency Assessment</option>
                                </select>
                            </div>
                            <!-- Client Information Section - Enhanced for Better UX -->
                            <div class="col-12" id="modalClientInfoSection">
                                <!-- Single Assessment Mode: Beautiful Client Information Card -->
                                <div id="modalSingleClientContainer">
                                    <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f8fafc, #ffffff); border-left: 4px solid #ef6c00 !important;">
                                        <div class="card-body p-4">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                     style="width: 45px; height: 45px; background: linear-gradient(135deg, #ef6c00, #ff8f00); color: white;">
                                                    <span class="material-icons">person</span>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0" style="color: #ef6c00; font-weight: 600;">Client Information</h6>
                                                    <small class="text-muted">Auto-populated from selected equipment</small>
                                                </div>
                                            </div>
                                            
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <span class="material-icons me-2 text-muted" style="font-size: 18px;">account_circle</span>
                                                        <span class="fw-semibold text-muted" style="font-size: 0.85rem;">CLIENT NAME</span>
                                                    </div>
                                                    <div id="modalClientNameDisplay" class="fw-bold" style="color: #374151; font-size: 1rem;">
                                                        Loading...
                                                    </div>
                                                    <input type="hidden" id="modal_client_name" name="client_name">
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <span class="material-icons me-2 text-muted" style="font-size: 18px;">business</span>
                                                        <span class="fw-semibold text-muted" style="font-size: 0.85rem;">OFFICE/DIVISION</span>
                                                    </div>
                                                    <div id="modalOfficeNameDisplay" class="fw-bold" style="color: #374151; font-size: 1rem;">
                                                        Loading...
                                                    </div>
                                                    <input type="hidden" id="modal_office_name" name="office_name">
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <span class="material-icons me-2 text-muted" style="font-size: 18px;">location_on</span>
                                                        <span class="fw-semibold text-muted" style="font-size: 0.85rem;">LOCATION</span>
                                                    </div>
                                                    <div id="modalOfficeLocationDisplay" class="fw-bold" style="color: #374151; font-size: 1rem;">
                                                        Loading...
                                                    </div>
                                                    <input type="hidden" id="modal_office_location" name="office_location">
                                                </div>
                                            </div>
                                            
                                            <!-- Edit Mode Toggle -->
                                            <div class="mt-3 pt-3 border-top">
                                                <button type="button" class="btn btn-outline-primary btn-sm" id="editClientInfoBtn" onclick="toggleClientInfoEdit()">
                                                    <span class="material-icons me-1" style="font-size: 16px;">edit</span>
                                                    Edit Information
                                                </button>
                                                <button type="button" class="btn btn-success btn-sm me-2" id="saveClientInfoBtn" onclick="saveClientInfoEdit()" style="display: none;">
                                                    <span class="material-icons me-1" style="font-size: 16px;">check</span>
                                                    Save Changes
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm" id="cancelClientInfoBtn" onclick="cancelClientInfoEdit()" style="display: none;">
                                                    <span class="material-icons me-1" style="font-size: 16px;">close</span>
                                                    Cancel
                                                </button>
                                            </div>
                                            
                                            <!-- Edit Form (Hidden by default) -->
                                            <div id="clientInfoEditForm" style="display: none;" class="mt-3 pt-3 border-top">
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Client Name</label>
                                                        <input type="text" class="form-control" id="modal_client_name_edit">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Office/Division</label>
                                                        <select class="form-select" id="modal_office_name_edit">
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
                                                    <div class="col-md-4">
                                                        <label class="form-label">Office Location</label>
                                                        <select class="form-select" id="modal_office_location_edit">
                                                            <option value="">Loading locations...</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Bulk Assessment Mode: Multiple Client Names -->
                                <div id="modalBulkClientsContainer" style="display: none;">
                                    <label class="form-label" id="modalClientNameLabel">Client Names</label>
                                    <div id="modalBulkClientsList" class="alert alert-info">
                                        <div class="text-muted">Client names will appear here when equipment is selected</div>
                                    </div>
                                    <small class="text-muted">Auto-populated from equipment assignments</small>
                                </div>
                            </div>
                            
                            <!-- Assessor Name Section -->
                            <div class="col-md-6">
                                <label for="modal_assessor_name" class="form-label">Assessor Name</label>
                                <input type="text" class="form-control" id="modal_assessor_name" name="assessor_name" value="<?php echo htmlspecialchars($fullName); ?>" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <span class="material-icons">close</span> Cancel
                    </button>
                    <button type="button" class="btn btn-primary" onclick="proceedToEquipmentAssessment()">
                        <span class="material-icons">assessment</span> Proceed to Equipment Assessment
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Equipment Assessment Modal -->
    <div class="modal fade" id="equipmentAssessmentModal" tabindex="-1" aria-labelledby="equipmentAssessmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #ef6c00; color: white;">
                    <h5 class="modal-title" id="equipmentAssessmentModalLabel">
                        <span class="material-icons align-middle me-2">assessment</span>
                        Equipment Assessment Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div id="modalSelectedEquipmentDetails">
                        <!-- Equipment assessment forms will be dynamically loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="backToAssessmentDetails()">
                        <span class="material-icons">arrow_back</span> Back to Details
                    </button>
                    <button type="button" class="btn btn-primary" onclick="saveAssessment()">
                        <span class="material-icons">save</span> Save Assessment
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        let selectedEquipment = [];
        let bulkAssessmentMode = false;
        
        // Debug mode - set to false for production
        const DEBUG_MODE = false;
        
        // Debug logging function - only logs if DEBUG_MODE is true
        function debugLog(...args) {
            if (DEBUG_MODE) {
                // Keep original console.log for debug mode only
                console.log(...args);
            }
        }
        
        // Debug error function - only logs errors if DEBUG_MODE is true
        function debugError(...args) {
            if (DEBUG_MODE) {
                debugError(...args);
            }
        }
        
        // Standardized error handling function
        function handleAjaxError(xhr, status, error, context = 'Operation') {
            debugError(`${context} Error:`, {
                status: status,
                error: error,
                statusCode: xhr.status,
                responseText: xhr.responseText
            });
            
            let userMessage = `${context} failed. `;
            
            // Handle specific error codes
            switch (xhr.status) {
                case 401:
                    userMessage += 'Please log in again.';
                    setTimeout(() => {
                        window.location.href = '../login.php';
                    }, 2000);
                    break;
                case 403:
                    userMessage += 'Access denied.';
                    break;
                case 404:
                    userMessage += 'Resource not found.';
                    break;
                case 422:
                    userMessage += 'Invalid data provided.';
                    break;
                case 500:
                    userMessage += 'Server error occurred.';
                    break;
                case 0:
                    userMessage += 'Network connection failed.';
                    break;
                default:
                    // Try to parse error message from response
                    try {
                        const response = JSON.parse(xhr.responseText);
                        userMessage += response.message || 'Unknown error occurred.';
                    } catch (e) {
                        userMessage += 'Unknown error occurred.';
                    }
            }
            
            // Show user-friendly error message
            showErrorMessage(userMessage);
            
            return userMessage;
        }
        
        // Enhanced error message display
        function showErrorMessage(message, type = 'error') {
            // Remove any existing error messages
            $('.error-alert').remove();
            
            const alertClass = type === 'success' ? 'alert-success' : type === 'warning' ? 'alert-warning' : 'alert-danger';
            const iconClass = type === 'success' ? 'check_circle' : type === 'warning' ? 'warning' : 'error';
            
            // Escape HTML to prevent XSS
            const escapedMessage = escapeHtml(message);
            
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible fade show error-alert" role="alert">
                    <span class="material-icons me-2">${iconClass}</span>
                    ${escapedMessage}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            // Insert at the top of the main content area
            $('.container-fluid').prepend(alertHtml);
            
            // Auto-dismiss after 10 seconds for non-critical messages
            if (type !== 'error') {
                setTimeout(() => {
                    $('.error-alert').fadeOut();
                }, 10000);
            }
        }
        
        // HTML escaping function to prevent XSS
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }
        
        // Handle bulk assessment mode toggle
        $(document).ready(function() {
            // Initialize Bootstrap tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Load office locations from database
            loadOfficeLocations();
            
            // Add keyboard support for search
            $('#equipmentSearch').on('keypress', function(e) {
                if (e.which === 13) { // Enter key
                    searchEquipment();
                }
            });
            
            $('#bulkAssessmentMode').on('change', function() {
                bulkAssessmentMode = $(this).is(':checked');
                
                // Update visual feedback for bulk mode card
                if (bulkAssessmentMode) {
                    $('#bulkModeCard').addClass('active');
                    $('#toggleText').text('Bulk Mode ON');
                } else {
                    $('#bulkModeCard').removeClass('active');
                    $('#toggleText').text('Bulk Mode');
                }
                
                // Clear any existing selections when switching modes
                selectedEquipment = [];
                $('#equipmentResults .equipment-card').removeClass('selected');
                $('#proceedToDetails').prop('disabled', true);
                
                // Toggle client name display mode
                if (bulkAssessmentMode) {
                    $('#normalModeInfo').hide();
                    $('#bulkModeInfo').show();
                    $('#bulkSearchFilters').show();
                } else {
                    $('#normalModeInfo').show();
                    $('#bulkModeInfo').hide();
                    $('#bulkSearchFilters').hide();
                    clearBulkFilters();
                }
                
                // Update selected count and re-render results if they exist
                updateSelectedCount();
                
                // If there are search results, re-display them with updated mode instructions
                const currentResults = $('#equipmentResults .equipment-card');
                if (currentResults.length > 0) {
                    // Trigger a re-search to update the display
                    const currentQuery = $('#equipmentSearch').val();
                    if (currentQuery.trim()) {
                        searchEquipment();
                    }
                }
            });

            // Handle quick equipment save - moved inside document ready
            $(document).on('click', '#saveQuickEquipment', function() {
                debugLog('🔧 Save equipment button clicked');
                
                // Debug: Check if form elements exist
                debugLog('Form elements check:');
                debugLog('Equipment type element:', $('#modal_equipment_type').length);
                debugLog('Property number element:', $('#modal_property_number').length);
                debugLog('Serial number element:', $('#modal_serial_number').length);
                
                const formData = {
                    // Basic Equipment Information
                    equipment_type: $('#modal_equipment_type').val(),
                    acquisition_type: $('#modal_acquisition_type').val() || 'Procurement',
                    brand: $('#modal_brand').val() || 'N/A',
                    model: $('#modal_model').val() || 'N/A',
                    date_acquisition: $('#modal_date_acquisition').val() || null,
                    
                    // Identification
                    property_number: $('#modal_property_number').val(),
                    serial_number: $('#modal_serial_number').val(),
                    computer_hostname: $('#modal_computer_hostname').val() || '',
                    
                    // Assignment Information
                    employee_name: $('#modal_employee_name').val() || 'N/A',
                    ad_user: $('#modal_ad_user').val() || '',
                    position: $('#modal_position').val() || 'N/A',
                    site_name: $('#modal_site_name').val() || 'DSWD Field Office V (Rawis)',
                    division: $('#modal_division').val() || 'N/A',
                    program_section: $('#modal_program_section').val() || 'N/A',
                    
                    // Technical Specifications
                    operating_system: $('#modal_operating_system').val() || '',
                    administration_type: $('#modal_administration_type').val() || 'Standard User',
                    processor: $('#modal_processor').val() || '',
                    ram_gb: $('#modal_ram_gb').val() || null,
                    
                    // Network Information
                    lan_mac_address: $('#modal_lan_mac_address').val() || '',
                    wireless_mac_address: $('#modal_wireless_mac_address').val() || '',
                    domain_name: $('#modal_domain_name').val() || '',
                    device_custodian: $('#modal_device_custodian').val() || 'N/A',
                    
                    // Software Information
                    office_product_key: $('#modal_office_product_key').val() || '',
                    office_email_account: $('#modal_office_email_account').val() || '',
                    os_product_key: $('#modal_os_product_key').val() || '',
                    endpoint_security: $('#modal_endpoint_security').val() || '',
                    
                    // Security & Configuration
                    with_xdr: $('#modal_with_xdr').is(':checked') ? 1 : 0,
                    with_naming_convention: $('#modal_with_naming_convention').is(':checked') ? 1 : 0,
                    os_update: $('#modal_os_update').is(':checked') ? 1 : 0,
                    
                    // Status & Notes
                    status: $('#modal_status').val() || 'Serviceable',
                    remarks: $('#modal_remarks').val() || '',
                    recorded_by: '<?php echo $fullName; ?>'
                };
                
                debugLog('Form data prepared:', formData);
                
                // Validate required fields
                debugLog('🔍 Validating required fields:');
                debugLog('Equipment type:', formData.equipment_type);
                debugLog('Serial number:', formData.serial_number);  
                debugLog('Property number:', formData.property_number);
                
                if (!formData.equipment_type || !formData.serial_number || !formData.property_number) {
                    debugError('❌ Validation failed - missing required fields');
                    alert('Please fill in all required fields (Equipment Type, Serial Number, Property Number)');
                    return;
                }
                
                debugLog('✅ Validation passed, sending to API...');
                
                // Save to inventory
                $.ajax({
                    url: '../api/v1/inventory_add.php',
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    beforeSend: function() {
                        debugLog('Sending equipment data to API...');
                        $('#saveQuickEquipment').prop('disabled', true).html('<i class="material-icons me-1" style="font-size: 16px;">hourglass_empty</i>Saving...');
                    },
                    success: function(response) {
                        debugLog('API response received:', response);
                        
                        if (response.success) {
                            debugLog('Equipment added successfully');
                            
                            // Hide modal
                            var addModal = bootstrap.Modal.getInstance(document.getElementById('addEquipmentModal'));
                            addModal.hide();
                            
                            // Show success message
                            $('#equipmentResults').html(`
                                <div class="alert alert-success">
                                    <i class="material-icons me-2">check_circle</i>
                                    <strong>Equipment added successfully!</strong> You can now search for it again.
                                    <div class="mt-2">
                                        <strong>Property Number:</strong> ${escapeHtml(formData.property_number)}<br>
                                        <strong>Serial Number:</strong> ${escapeHtml(formData.serial_number)}<br>
                                        <strong>Equipment Type:</strong> ${escapeHtml(formData.equipment_type)}
                                    </div>
                                </div>
                            `);
                            
                            // Clear form
                            $('#quickAddEquipmentForm')[0].reset();
                            
                            // Auto-search for the newly added equipment
                            setTimeout(function() {
                                $('#equipmentSearch').val(formData.property_number);
                                searchEquipment();
                            }, 1500);
                            
                        } else {
                            debugError('API returned failure:', response.message);
                            alert('Error adding equipment: ' + (response.message || 'Unknown error'));
                        }
                    },
                    error: function(xhr, status, error) {
                        handleAjaxError(xhr, status, error, 'Equipment addition');
                    },
                    complete: function() {
                        debugLog('Equipment save request completed');
                        $('#saveQuickEquipment').prop('disabled', false).html('<i class="material-icons me-1" style="font-size: 16px;">save</i>Save & Use for Assessment');
                    }
                });
            });
        });
        
        function updateSelectedCount() {
            const count = selectedEquipment.length;
            $('#selectedCount').text(count);
            
            // Update badge visibility and color based on count
            const badge = $('#selectedCountBadge');
            if (count > 0) {
                badge.removeClass('bg-secondary').addClass('bg-success');
                badge.show();
            } else {
                badge.removeClass('bg-success').addClass('bg-secondary');
            }
        }
        
        function loadOfficeLocations() {
            debugLog('Loading office locations from database...');
            
            $.ajax({
                url: '../api/v1/get_locations.php',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    debugLog('Office locations response:', response);
                    
                    // Clear the dropdown and add default option
                    let locationOptions = '<option value="">Select Location</option>';
                    
                    if (response && response.success && response.locations && response.locations.length > 0) {
                        // Add locations from database
                        response.locations.forEach(function(location) {
                            if (location && location.trim() !== '') {
                                const escapedLocation = escapeHtml(location);
                                locationOptions += `<option value="${escapedLocation}">${escapedLocation}</option>`;
                            }
                        });
                        debugLog(`Loaded ${response.locations.length} locations from database`);
                    } else {
                        debugLog('No locations from database, using fallback locations');
                        // Fallback to static locations if no database locations found
                        const staticLocations = [
                            'DSWD Field Office V (Rawis)',
                            'DSWD Field Office V (Buraguis)',
                            'KALAHI and SLP RPMO',
                            'POO Albay',
                            'SWAD and POO Camarines Sur',
                            'SWAD and POO Camarines Norte',
                            'SWAD and POO Masbate',
                            'SWAD and POO Catanduanes',
                            'SWAD and POO Sorsogon',
                            'AICS-CIS RPMO'
                        ];
                        
                        staticLocations.forEach(function(location) {
                            locationOptions += `<option value="${location}">${location}</option>`;
                        });
                    }
                    
                    // Add "Other" option
                    locationOptions += '<option value="Other">Other</option>';
                    
                    // Update modal dropdown
                    $('#modal_office_location').html(locationOptions);
                    
                    // Also update bulk filter dropdown
                    let filterOptions = '<option value="">All Locations</option>';
                    if (response && response.success && response.locations && response.locations.length > 0) {
                        response.locations.forEach(function(location) {
                            if (location && location.trim() !== '') {
                                const escapedLocation = escapeHtml(location);
                                filterOptions += `<option value="${escapedLocation}">${escapedLocation}</option>`;
                            }
                        });
                    } else {
                        const staticLocations = [
                            'DSWD Field Office V (Rawis)',
                            'DSWD Field Office V (Buraguis)',
                            'KALAHI and SLP RPMO',
                            'POO Albay',
                            'SWAD and POO Camarines Sur',
                            'SWAD and POO Camarines Norte',
                            'SWAD and POO Masbate',
                            'SWAD and POO Catanduanes',
                            'SWAD and POO Sorsogon',
                            'AICS-CIS RPMO'
                        ];
                        
                        staticLocations.forEach(function(location) {
                            filterOptions += `<option value="${location}">${location}</option>`;
                        });
                    }
                    $('#filterLocation').html(filterOptions);
                    
                    debugLog('Office locations loaded successfully');
                },
                error: function(xhr, status, error) {
                    handleAjaxError(xhr, status, error, 'Loading office locations');
                    
                    // Fallback to static locations on error
                    const staticLocations = [
                        'DSWD Field Office V (Rawis)',
                        'DSWD Field Office V (Buraguis)',
                        'KALAHI and SLP RPMO',
                        'POO Albay',
                        'SWAD and POO Camarines Sur',
                        'SWAD and POO Camarines Norte',
                        'SWAD and POO Masbate',
                        'SWAD and POO Catanduanes',
                        'SWAD and POO Sorsogon',
                        'AICS-CIS RPMO'
                    ];
                    
                    let locationOptions = '<option value="">Select Location</option>';
                    staticLocations.forEach(function(location) {
                        locationOptions += `<option value="${location}">${location}</option>`;
                    });
                    locationOptions += '<option value="Other">Other</option>';
                    
                    let filterOptions = '<option value="">All Locations</option>';
                    staticLocations.forEach(function(location) {
                        filterOptions += `<option value="${location}">${location}</option>`;
                    });
                    
                    $('#modal_office_location').html(locationOptions);
                    $('#filterLocation').html(filterOptions);
                    
                    debugLog('Fallback locations loaded');
                }
            });
        }
        
        function applyBulkFilters() {
            const employee = $('#filterEmployee').val();
            const location = $('#filterLocation').val();
            const equipmentType = $('#filterEquipmentType').val();
            
            if (!employee && !location && !equipmentType) {
                alert('Please select at least one filter criteria.');
                return;
            }
            
            // Build search query based on filters
            let searchTerms = [];
            if (employee) searchTerms.push(employee);
            if (location) searchTerms.push(location);
            if (equipmentType) searchTerms.push(equipmentType);
            
            const query = searchTerms.join(' ');
            $('#equipmentSearch').val(query);
            searchEquipment();
        }
        
        function clearBulkFilters() {
            $('#filterEmployee').val('');
            $('#filterLocation').val('');
            $('#filterEquipmentType').val('');
            $('#equipmentSearch').val('');
            $('#equipmentResults').html(`
                <div class="text-center py-4">
                    <span class="material-icons" style="font-size: 48px; color: #ddd;">inventory_2</span>
                    <p class="text-muted mt-2">Use the search above to find equipment from inventory.</p>
                    <p class="text-muted">If equipment is not found, add it to inventory first.</p>
                </div>
            `);
        }
        
        // Client Information Edit Functions
        function toggleClientInfoEdit() {
            // Hide display and show edit form
            $('#modalClientNameDisplay, #modalOfficeNameDisplay, #modalOfficeLocationDisplay').parent().hide();
            $('#clientInfoEditForm').show();
            
            // Hide edit button, show save/cancel buttons
            $('#editClientInfoBtn').hide();
            $('#saveClientInfoBtn, #cancelClientInfoBtn').show();
            
            // Populate edit form with current values
            $('#modal_client_name_edit').val($('#modal_client_name').val());
            $('#modal_office_name_edit').val($('#modal_office_name').val());
            $('#modal_office_location_edit').val($('#modal_office_location').val());
            
            // Load locations for edit dropdown if not already loaded
            if ($('#modal_office_location_edit option').length <= 1) {
                loadEditLocations();
            }
        }
        
        function saveClientInfoEdit() {
            // Get values from edit form
            const clientName = $('#modal_client_name_edit').val().trim();
            const officeName = $('#modal_office_name_edit').val();
            const officeLocation = $('#modal_office_location_edit').val();
            
            // Validate required fields
            if (!clientName || !officeName || !officeLocation) {
                alert('Please fill in all required fields.');
                return;
            }
            
            // Update hidden inputs and display values
            $('#modal_client_name').val(clientName);
            $('#modal_office_name').val(officeName);
            $('#modal_office_location').val(officeLocation);
            
            $('#modalClientNameDisplay').text(clientName);
            $('#modalOfficeNameDisplay').text(officeName);
            $('#modalOfficeLocationDisplay').text(officeLocation);
            
            // Hide edit form and show display
            cancelClientInfoEdit();
        }
        
        function cancelClientInfoEdit() {
            // Show display and hide edit form
            $('#modalClientNameDisplay, #modalOfficeNameDisplay, #modalOfficeLocationDisplay').parent().show();
            $('#clientInfoEditForm').hide();
            
            // Show edit button, hide save/cancel buttons
            $('#editClientInfoBtn').show();
            $('#saveClientInfoBtn, #cancelClientInfoBtn').hide();
        }
        
        function loadEditLocations() {
            debugLog('Loading locations for edit dropdown...');
            
            $.ajax({
                url: '../api/v1/get_locations.php',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    let locationOptions = '<option value="">Select Location</option>';
                    
                    if (response && response.success && response.locations && response.locations.length > 0) {
                        response.locations.forEach(function(location) {
                            if (location && location.trim() !== '') {
                                locationOptions += `<option value="${location}">${location}</option>`;
                            }
                        });
                    } else {
                        // Fallback to static locations
                        const staticLocations = [
                            'DSWD Field Office V (Rawis)',
                            'DSWD Field Office V (Buraguis)',
                            'KALAHI and SLP RPMO',
                            'POO Albay',
                            'SWAD and POO Camarines Sur',
                            'SWAD and POO Camarines Norte',
                            'SWAD and POO Masbate',
                            'SWAD and POO Catanduanes',
                            'SWAD and POO Sorsogon',
                            'AICS-CIS RPMO'
                        ];
                        
                        staticLocations.forEach(function(location) {
                            locationOptions += `<option value="${location}">${location}</option>`;
                        });
                    }
                    
                    locationOptions += '<option value="Other">Other</option>';
                    $('#modal_office_location_edit').html(locationOptions);
                },
                error: function(xhr, status, error) {
                    debugError('Error loading edit locations:', error);
                    // Use fallback locations on error
                    const staticLocations = [
                        'DSWD Field Office V (Rawis)',
                        'DSWD Field Office V (Buraguis)',
                        'KALAHI and SLP RPMO',
                        'POO Albay',
                        'SWAD and POO Camarines Sur',
                        'SWAD and POO Camarines Norte',
                        'SWAD and POO Masbate',
                        'SWAD and POO Catanduanes',
                        'SWAD and POO Sorsogon',
                        'AICS-CIS RPMO'
                    ];
                    
                    let locationOptions = '<option value="">Select Location</option>';
                    staticLocations.forEach(function(location) {
                        locationOptions += `<option value="${location}">${location}</option>`;
                    });
                    locationOptions += '<option value="Other">Other</option>';
                    
                    $('#modal_office_location_edit').html(locationOptions);
                }
            });
        }
        
        function nextStep(step) {
            // This function is now deprecated as we use modals
            debugLog('nextStep function called but using modals instead');
        }
        
        function prevStep(step) {
            // This function is now deprecated as we use modals
            debugLog('prevStep function called but using modals instead');
        }
        
        function openAssessmentDetailsModal() {
            // Validate equipment selection before opening modal
            if (selectedEquipment.length === 0) {
                alert('Please select at least one equipment before proceeding.');
                return;
            }
            
            // Handle bulk assessment mode
            if (bulkAssessmentMode && selectedEquipment.length > 1) {
                // Update summary for bulk assessment
                updateModalBulkAssessmentSummary();
            } else {
                // Auto-populate client information for single assessment
                populateModalClientInformation();
            }
            
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('assessmentDetailsModal'));
            modal.show();
        }
        
        // Enhanced form validation function
        function validateAssessmentForm() {
            const errors = [];
            
            // Validate basic form fields
            const assessmentDate = $('#modal_assessment_date').val();
            const assessmentType = $('#modal_assessment_type').val();
            const assessorName = $('#modal_assessor_name').val();
            
            if (!assessmentDate) {
                errors.push('Assessment date is required');
                $('#modal_assessment_date').addClass('is-invalid');
            } else {
                $('#modal_assessment_date').removeClass('is-invalid');
            }
            
            if (!assessmentType) {
                errors.push('Assessment type is required');
                $('#modal_assessment_type').addClass('is-invalid');
            } else {
                $('#modal_assessment_type').removeClass('is-invalid');
            }
            
            if (!assessorName || assessorName.trim() === '') {
                errors.push('Assessor name is required');
                $('#modal_assessor_name').addClass('is-invalid');
            } else {
                $('#modal_assessor_name').removeClass('is-invalid');
            }
            
            // Validate equipment selection
            if (selectedEquipment.length === 0) {
                errors.push('At least one equipment must be selected');
            }
            
            // Validate client information for single assessment
            if (!bulkAssessmentMode) {
                const clientName = $('#modal_client_name').val() || $('#modalClientNameDisplay').text();
                const officeName = $('#modal_office_name').val() || $('#modalOfficeNameDisplay').text();
                const officeLocation = $('#modal_office_location').val() || $('#modalOfficeLocationDisplay').text();
                
                if (!clientName || clientName === 'Loading...' || clientName === 'N/A' || clientName.trim() === '') {
                    errors.push('Client name is required');
                }
                
                if (!officeName || officeName === 'Not specified' || officeName.trim() === '') {
                    errors.push('Office name is required');
                }
                
                if (!officeLocation || officeLocation === 'Not specified' || officeLocation.trim() === '') {
                    errors.push('Office location is required');
                }
            }
            
            // Display errors if any
            if (errors.length > 0) {
                let errorMessage = 'Please fix the following errors:\n\n';
                errors.forEach((error, index) => {
                    errorMessage += `${index + 1}. ${error}\n`;
                });
                alert(errorMessage);
                return false;
            }
            
            return true;
        }
        
        function proceedToEquipmentAssessment() {
            // Use enhanced validation
            if (!validateAssessmentForm()) {
                return;
            }
            
            // Hide details modal and show equipment assessment modal
            var detailsModal = bootstrap.Modal.getInstance(document.getElementById('assessmentDetailsModal'));
            detailsModal.hide();
            
            // Load assessment forms when opening equipment assessment modal
            loadModalAssessmentForms();
            
            // Show equipment assessment modal
            var assessmentModal = new bootstrap.Modal(document.getElementById('equipmentAssessmentModal'));
            assessmentModal.show();
        }
        
        function backToAssessmentDetails() {
            // Hide equipment assessment modal and show details modal
            var assessmentModal = bootstrap.Modal.getInstance(document.getElementById('equipmentAssessmentModal'));
            assessmentModal.hide();
            
            var detailsModal = new bootstrap.Modal(document.getElementById('assessmentDetailsModal'));
            detailsModal.show();
        }
        
        function updateModalBulkAssessmentSummary() {
            // Get equipment details and clients for selected items
            let equipmentList = [];
            let clientLocationMap = new Map();
            
            selectedEquipment.forEach(equipmentId => {
                const card = $(`.equipment-card[data-equipment-id="${equipmentId}"]`);
                const equipmentType = card.find('h6').text().split(' - ')[0] || 'Unknown Equipment';
                const propertyNumberText = card.find('small:contains("Property Number:")').text();
                const propertyNumber = propertyNumberText ? propertyNumberText.replace('Property Number: ', '').trim() : 'No Property Number';
                const clientName = card.find('p:contains("Assigned to:")').text().replace('Assigned to: ', '').trim();
                const location = card.find('p:contains("Location:")').text().replace('Location: ', '').trim() || 'Unknown Location';
                
                // Only add to list if we have valid equipment type
                if (equipmentType && equipmentType !== 'Unknown Equipment') {
                    equipmentList.push(`${equipmentType} (${propertyNumber || 'No Property Number'})`);
                } else {
                    equipmentList.push(`Equipment ID ${equipmentId} (${propertyNumber || 'No Property Number'})`);
                }
                
                // Add client with location to map if valid
                if (clientName && clientName !== 'N/A' && clientName !== '') {
                    if (!clientLocationMap.has(clientName)) {
                        clientLocationMap.set(clientName, new Set());
                    }
                    clientLocationMap.get(clientName).add(location);
                }
            });
            
            const clientsArray = Array.from(clientLocationMap.keys());
            const clientsWithLocations = Array.from(clientLocationMap.entries())
                .map(([clientName, locations]) => {
                    const locationList = Array.from(locations).join(', ');
                    return `${clientName} (${locationList})`;
                });
            
            const summaryHtml = `
                <div class="mb-3">
                    <strong>Bulk Assessment Mode:</strong> ${selectedEquipment.length} equipment selected
                </div>
                <div class="mb-2">
                    <small class="text-muted">Equipment List:</small>
                    <ul class="list-unstyled ms-3 small">
                        ${equipmentList.map(item => `<li>• ${item}</li>`).join('')}
                    </ul>
                </div>
            `;
            
            $('#modalSelectedEquipmentSummary').html(summaryHtml);
            
            // Show clients summary with locations
            if (clientsArray.length > 0) {
                $('#modalClientsList').html(clientsWithLocations.join('; '));
                $('#modalClientsSummary').show();
                
                // Store clients for use in save function
                window.currentAssessmentClients = clientsArray;
                
                // Configure modal UI for bulk mode
                $('#modalSingleClientContainer').hide();
                $('#modalBulkClientsContainer').show();
                
                $('#modalBulkClientsList').html(`
                    <strong>Clients involved:</strong><br>
                    ${clientsWithLocations.join('<br>')}
                `);
            } else {
                $('#modalClientsSummary').hide();
                window.currentAssessmentClients = [];
            }
            
            // Auto-populate from the first selected equipment
            const firstEquipmentId = selectedEquipment[0];
            populateModalClientInformationFromId(firstEquipmentId);
        }
        
        function populateModalClientInformation() {
            if (selectedEquipment.length === 0) return;
            
            $.ajax({
                url: '../api/v1/equipment_details.php',
                method: 'POST',
                data: { equipment_ids: JSON.stringify(selectedEquipment) },
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        const equipment = response.data[0];
                        
                        // Update hidden inputs
                        $('#modal_client_name').val(equipment.employee_name || equipment.assigned_to || 'N/A');
                        
                        // Map division values to dropdown options
                        const divisionMapping = {
                            'RICTMS': 'RICTMS',
                            'ICTMS': 'RICTMS',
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
                        
                        const mappedDivision = divisionMapping[equipment.division] || equipment.division || '';
                        $('#modal_office_name').val(mappedDivision);
                        $('#modal_office_location').val(equipment.site_name || equipment.office_location || '');
                        
                        // Update display elements for card view
                        $('#modalClientNameDisplay').text(equipment.employee_name || equipment.assigned_to || 'N/A');
                        $('#modalOfficeNameDisplay').text(mappedDivision || 'Not specified');
                        $('#modalOfficeLocationDisplay').text(equipment.site_name || equipment.office_location || 'Not specified');
                        
                        // Set summary for single equipment
                        const summaryText = `${equipment.equipment_type || 'Equipment'} - ${equipment.property_number || 'No Property Number'}`;
                        $('#modalSelectedEquipmentSummary').text(summaryText);
                        
                        // Configure modal UI for single mode
                        $('#modalSingleClientContainer').show();
                        $('#modalBulkClientsContainer').hide();
                        $('#modalClientsSummary').hide();
                    }
                },
                error: function() {
                    alert('Error loading equipment details');
                }
            });
        }
        
        function populateModalClientInformationFromId(equipmentId) {
            $.ajax({
                url: '../api/v1/equipment_details.php',
                method: 'POST',
                data: { equipment_ids: JSON.stringify([equipmentId]) },
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        const equipment = response.data[0];
                        
                        // Map division values to dropdown options
                        const divisionMapping = {
                            'RICTMS': 'RICTMS',
                            'ICTMS': 'RICTMS',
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
                        
                        const mappedDivision = divisionMapping[equipment.division] || equipment.division || '';
                        
                        // Update hidden inputs
                        $('#modal_office_name').val(mappedDivision);
                        $('#modal_office_location').val(equipment.site_name || equipment.office_location || '');
                        
                        // Update display elements for card view
                        $('#modalOfficeNameDisplay').text(mappedDivision || 'Not specified');
                        $('#modalOfficeLocationDisplay').text(equipment.site_name || equipment.office_location || 'Not specified');
                    }
                },
                error: function() {
                    debugLog('Error loading equipment details for modal');
                }
            });
        }
        
        function loadModalAssessmentForms() {
            if (selectedEquipment.length === 0) return;
            
            $.ajax({
                url: '../api/v1/equipment_details.php',
                method: 'POST',
                data: { equipment_ids: JSON.stringify(selectedEquipment) },
                success: function(response) {
                    if (response.success) {
                        let formsHtml = '';
                        response.data.forEach(function(equipment, index) {
                            formsHtml += generateEquipmentAssessmentForm(equipment, index);
                        });
                        $('#modalSelectedEquipmentDetails').html(formsHtml);
                    }
                },
                error: function() {
                    alert('Error loading equipment assessment forms');
                }
            });
        }
        
        function generateEquipmentAssessmentForm(equipment, index) {
            const equipmentType = equipment.equipment_type || equipment.category || 'Equipment';
            const propertyNumber = equipment.property_number || 'N/A';
            const serialNumber = equipment.serial_number || 'N/A';
            const assignedTo = equipment.employee_name || 'N/A';
            const brand = equipment.brand || 'N/A';
            const model = equipment.model || 'N/A';
            const currentStatus = equipment.status || 'N/A';
            const location = equipment.site_name || 'N/A';
            
            // Auto-select current status based on latest inventory data
            const statusOptions = ['Serviceable', 'Unserviceable', 'For Repair', 'For Disposal', 'Missing', 'Under Maintenance'];
            const statusOptionsHtml = statusOptions.map(status => {
                const selected = status === currentStatus ? 'selected' : '';
                return `<option value="${status}" ${selected}>${status}</option>`;
            }).join('');
            
            return `
                <div class="card mb-4" id="equipment-${equipment.id}">
                    <div class="card-header" style="background-color: #ef6c00; color: white;">
                        <h6 class="mb-0 d-flex align-items-center">
                            <span class="material-icons me-2">computer</span>
                            ${equipmentType} - ${propertyNumber}
                            <span class="badge bg-light text-dark ms-auto">Equipment #${index + 1}</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- Equipment Information Summary -->
                        <div class="row mb-4 p-3" style="background-color: #f8f9fa; border-radius: 8px;">
                            <div class="col-md-3">
                                <small class="text-muted">PROPERTY NUMBER</small>
                                <div class="fw-bold">${propertyNumber}</div>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">SERIAL NUMBER</small>
                                <div class="fw-bold">${serialNumber}</div>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">ASSIGNED TO</small>
                                <div class="fw-bold">${assignedTo}</div>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">CURRENT STATUS</small>
                                <div class="fw-bold text-primary">${currentStatus}</div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <small class="text-muted">BRAND</small>
                                <div class="fw-bold">${brand}</div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <small class="text-muted">MODEL</small>
                                <div class="fw-bold">${model}</div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <small class="text-muted">LOCATION</small>
                                <div class="fw-bold">${location}</div>
                            </div>
                        </div>
                        
                        <!-- Assessment Form Fields -->
                        <div class="row g-3">
                            <!-- Hidden fields for database compatibility -->
                            <input type="hidden" id="category_${equipment.id}" value="${equipmentType}">
                            <input type="hidden" id="unitName_${equipment.id}" value="${brand} ${model}">
                            <input type="hidden" id="model_${equipment.id}" value="${model}">
                            <input type="hidden" id="serialNumber_${equipment.id}" value="${serialNumber}">
                            <input type="hidden" id="propertyNumber_${equipment.id}" value="${propertyNumber}">
                            <input type="hidden" id="status_before_${equipment.id}" value="${currentStatus}">
                            <input type="hidden" id="inventory_equipment_id_${equipment.id}" value="${equipment.id}">
                            
                            <!-- Current Status Assessment (Auto-populated from latest inventory data) -->
                            <div class="col-md-6">
                                <label for="status_${equipment.id}" class="form-label">
                                    <span class="material-icons me-1" style="font-size: 16px;">assignment_turned_in</span>
                                    Current Status Assessment <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="status_${equipment.id}" name="status_${equipment.id}" required>
                                    <option value="">Select Current Status</option>
                                    ${statusOptionsHtml}
                                </select>
                                <small class="text-muted">Auto-populated based on latest inventory data</small>
                            </div>
                            
                            <!-- Status After Assessment -->
                            <div class="col-md-6">
                                <label for="status_after_${equipment.id}" class="form-label">
                                    <span class="material-icons me-1" style="font-size: 16px;">assignment_late</span>
                                    Recommended Status
                                </label>
                                <select class="form-select" id="status_after_${equipment.id}" name="status_after_${equipment.id}">
                                    <option value="">Select Recommended Status</option>
                                    <option value="Serviceable">Serviceable</option>
                                    <option value="Unserviceable">Unserviceable</option>
                                    <option value="For Repair">For Repair</option>
                                    <option value="For Disposal">For Disposal</option>
                                    <option value="Missing">Missing</option>
                                    <option value="Under Maintenance">Under Maintenance</option>
                                </select>
                                <small class="text-muted">Recommended status after assessment</small>
                            </div>
                            
                            <!-- Estimated Cost -->
                            <div class="col-md-6">
                                <label for="estimated_cost_${equipment.id}" class="form-label">
                                    <span class="material-icons me-1" style="font-size: 16px;">attach_money</span>
                                    Estimated Cost (PHP)
                                </label>
                                <input type="number" class="form-control" id="estimated_cost_${equipment.id}" name="estimated_cost_${equipment.id}" 
                                       placeholder="0.00" step="0.01" min="0">
                                <small class="text-muted">Leave blank if no cost involved</small>
                            </div>
                            
                            <!-- Assessment Findings -->
                            <div class="col-12">
                                <label for="findings_${equipment.id}" class="form-label">
                                    <span class="material-icons me-1" style="font-size: 16px;">search</span>
                                    Assessment Findings <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="findings_${equipment.id}" name="findings_${equipment.id}" 
                                          rows="4" required placeholder="Describe the current condition, issues found, and overall assessment of this equipment..."></textarea>
                                <small class="text-muted">Detail your findings about the equipment's current condition</small>
                            </div>
                            
                            <!-- Recommendations -->
                            <div class="col-12">
                                <label for="recommendations_${equipment.id}" class="form-label">
                                    <span class="material-icons me-1" style="font-size: 16px;">lightbulb</span>
                                    Recommendations
                                </label>
                                <textarea class="form-control" id="recommendations_${equipment.id}" name="recommendations_${equipment.id}" 
                                          rows="3" placeholder="Provide specific recommendations for this equipment..."></textarea>
                                <small class="text-muted">Specific actions or recommendations based on your assessment</small>
                            </div>
                            
                            <!-- Additional Notes -->
                            <div class="col-12">
                                <label for="notes_${equipment.id}" class="form-label">
                                    <span class="material-icons me-1" style="font-size: 16px;">note_add</span>
                                    Additional Notes
                                </label>
                                <textarea class="form-control" id="notes_${equipment.id}" name="notes_${equipment.id}" 
                                          rows="2" placeholder="Any additional notes or observations..."></textarea>
                                <small class="text-muted">Any other relevant information or observations</small>
                            </div>
                            
                            <!-- File Attachments -->
                            <div class="col-md-6">
                                <label for="assessment_image_${equipment.id}" class="form-label">
                                    <span class="material-icons me-1" style="font-size: 16px;">image</span>
                                    Assessment Image
                                </label>
                                <input type="file" class="form-control" id="assessment_image_${equipment.id}" name="assessment_image_${equipment.id}" 
                                       accept="image/*" onchange="previewImage(${equipment.id})">
                                <small class="text-muted">Upload photo of equipment condition</small>
                                <div id="image_preview_${equipment.id}" class="mt-2" style="display: none;">
                                    <img id="img_preview_${equipment.id}" src="" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 5px;">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="assessment_pdf_${equipment.id}" class="form-label">
                                    <span class="material-icons me-1" style="font-size: 16px;">picture_as_pdf</span>
                                    Assessment Document
                                </label>
                                <input type="file" class="form-control" id="assessment_pdf_${equipment.id}" name="assessment_pdf_${equipment.id}" 
                                       accept=".pdf" onchange="previewPdf(${equipment.id})">
                                <small class="text-muted">Upload related PDF documents</small>
                                <div id="pdf_preview_${equipment.id}" class="mt-2" style="display: none;">
                                    <span class="badge bg-danger">
                                        <span class="material-icons me-1" style="font-size: 14px;">picture_as_pdf</span>
                                        <span id="pdf_name_${equipment.id}"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        function previewImage(equipmentId) {
            const fileInput = document.getElementById(`assessment_image_${equipmentId}`);
            const preview = document.getElementById(`image_preview_${equipmentId}`);
            const imgElement = document.getElementById(`img_preview_${equipmentId}`);
            
            if (fileInput.files && fileInput.files[0]) {
                const file = fileInput.files[0];
                
                // Validate file type
                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image file.');
                    fileInput.value = '';
                    preview.style.display = 'none';
                    return;
                }
                
                // Validate file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Image file size must be less than 5MB.');
                    fileInput.value = '';
                    preview.style.display = 'none';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    imgElement.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }
        
        function previewPdf(equipmentId) {
            const fileInput = document.getElementById(`assessment_pdf_${equipmentId}`);
            const preview = document.getElementById(`pdf_preview_${equipmentId}`);
            const nameElement = document.getElementById(`pdf_name_${equipmentId}`);
            
            if (fileInput.files && fileInput.files[0]) {
                const file = fileInput.files[0];
                
                // Validate file type
                if (file.type !== 'application/pdf') {
                    alert('Please select a valid PDF file.');
                    fileInput.value = '';
                    preview.style.display = 'none';
                    return;
                }
                
                // Validate file size (max 10MB)
                if (file.size > 10 * 1024 * 1024) {
                    alert('PDF file size must be less than 10MB.');
                    fileInput.value = '';
                    preview.style.display = 'none';
                    return;
                }
                
                nameElement.textContent = file.name;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        }
        
        function searchEquipment() {
            const query = $('#equipmentSearch').val();
            debugLog('Search function called with query:', query);
            
            if (!query.trim()) {
                alert('Please enter a search term');
                return;
            }
            
            // Show loading state
            $('#equipmentResults').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-2">Searching equipment...</p>
                </div>
            `);
            
            debugLog('Making AJAX request to:', '../api/v1/equipment_search.php');
            debugLog('Request data:', { query: query });
            
            $.ajax({
                url: '../api/v1/equipment_search.php',
                method: 'POST',
                data: { query: query },
                dataType: 'json',
                timeout: 10000, // 10 second timeout
                beforeSend: function() {
                    debugLog('AJAX request started');
                },
                success: function(response) {
                    debugLog('AJAX success - Raw response:', response);
                    debugLog('Response type:', typeof response);
                    debugLog('Response success:', response?.success);
                    debugLog('Response data:', response?.data);
                    
                    if (response && response.success) {
                        debugLog('Calling displayEquipmentResults with:', response.data);
                        displayEquipmentResults(response.data);
                    } else {
                        debugLog('No equipment found or response failed. Response message:', response?.message);
                        const notFoundHtml = `
                            <div class="alert alert-warning d-flex align-items-center justify-content-between">
                                <div>
                                    <i class="material-icons me-2">warning</i>
                                    <strong>Equipment not found in inventory.</strong>
                                    <p class="mb-0 mt-1">${response?.message || 'Please add the equipment to inventory first, then search again.'}</p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-primary btn-sm me-2" onclick="openAddEquipmentModal('${query.replace(/'/g, '\\\'')}')" style="background-color: #ef6c00; border-color: #ef6c00;">
                                        <i class="material-icons me-1" style="font-size: 16px;">add</i> Add to Inventory
                                    </button>
                                </div>
                            </div>
                        `;
                        $('#equipmentResults').html(notFoundHtml);
                    }
                },
                error: function(xhr, status, error) {
                    debugError('AJAX error occurred');
                    debugError('Status:', status);
                    debugError('Error:', error);
                    debugError('XHR Status:', xhr.status);
                    debugError('XHR Status Text:', xhr.statusText);
                    debugError('Response text:', xhr.responseText);
                    
                    let errorMessage = error;
                    if (xhr.responseText) {
                        try {
                            const errorResponse = JSON.parse(xhr.responseText);
                            errorMessage = errorResponse.message || error;
                        } catch (e) {
                            debugError('Could not parse error response as JSON:', e);
                            errorMessage = 'Server returned invalid response. Check console for details.';
                        }
                    }
                    
                    const errorHtml = `
                        <div class="alert alert-danger">
                            <i class="material-icons me-2">error</i>
                            <strong>Error searching equipment:</strong> ${errorMessage}
                            <p class="mb-0 mt-1">
                                ${status === 'timeout' ? 'The search request timed out. Please try again.' : 'Please try again or contact support if the problem persists.'}
                            </p>
                            <details class="mt-2">
                                <summary>Debug Information</summary>
                                <pre class="small mt-2">Status: ${status}
Error: ${error}
XHR Status: ${xhr.status}
XHR Status Text: ${xhr.statusText}
Response: ${xhr.responseText || 'No response text'}</pre>
                            </details>
                            <div class="mt-2">
                                <button type="button" class="btn btn-primary btn-sm" onclick="openAddEquipmentModal('${query.replace(/'/g, '\\\'')}')" style="background-color: #ef6c00; border-color: #ef6c00;">
                                    <i class="material-icons me-1" style="font-size: 16px;">add</i> Add to Inventory Instead
                                </button>
                            </div>
                        </div>
                    `;
                    $('#equipmentResults').html(errorHtml);
                },
                complete: function() {
                    debugLog('AJAX request completed');
                }
            });
        }
        
        function displayEquipmentResults(equipment) {
            let html = '<div class="row">';
            
            if (bulkAssessmentMode && equipment.length > 0) {
                html += `
                    <div class="col-12 mb-3">
                        <div class="alert alert-info">
                            <i class="material-icons me-2">info</i>Click on equipment cards to select multiple items
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAllEquipment()">
                                    Select All
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary ms-1" onclick="deselectAllEquipment()">
                                    Deselect All
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            } else if (!bulkAssessmentMode && equipment.length > 0) {
                html += `
                    <div class="col-12 mb-3">
                        <div class="alert alert-primary">
                            <i class="material-icons me-2">touch_app</i>
                            Click on one equipment card to select it
                        </div>
                    </div>
                `;
            }
            
            equipment.forEach(function(item) {
                const isSelected = selectedEquipment.includes(item.id);
                const equipmentType = item.equipment_type || item.category || 'Equipment';
                const propertyNumber = item.property_number || item.propertyNumber || 'N/A';
                const serialNumber = item.serial_number || item.serialNumber || 'N/A';
                const brand = item.brand || 'N/A';
                const model = item.model || '';
                const assignedTo = item.employee_name || 'N/A';
                const location = item.site_name || 'N/A';
                const status = item.status || 'Unknown';
                
                // Create status badge
                let statusBadge = '';
                const statusLower = status.toLowerCase();
                if (statusLower === 'unserviceable' || statusLower.includes('unserviceable')) {
                    statusBadge = '<span class="status-badge status-unserviceable">Unserviceable</span>';
                } else if (statusLower === 'serviceable' || statusLower.includes('serviceable')) {
                    statusBadge = '<span class="status-badge status-serviceable">Serviceable</span>';
                } else if (statusLower.includes('repair')) {
                    statusBadge = '<span class="status-badge status-for-repair">For Repair</span>';
                } else if (statusLower.includes('disposal')) {
                    statusBadge = '<span class="status-badge" style="background-color: #dc3545; color: white;">For Disposal</span>';
                } else if (statusLower.includes('missing')) {
                    statusBadge = '<span class="status-badge" style="background-color: #fd7e14; color: white;">Missing</span>';
                } else if (statusLower.includes('maintenance')) {
                    statusBadge = '<span class="status-badge" style="background-color: #6f42c1; color: white;">Under Maintenance</span>';
                } else {
                    statusBadge = `<span class="status-badge" style="background-color: #e2e8f0; color: #64748b;">${status}</span>`;
                }
                
                html += `
                    <div class="col-md-6 mb-3">
                        <div class="equipment-card p-3 ${isSelected ? 'selected' : ''}" onclick="selectEquipment(${item.id})" data-equipment-id="${item.id}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 text-primary">${equipmentType}</h6>
                                        ${statusBadge}
                                    </div>
                                    <div class="equipment-details">
                                        <p class="mb-1 small"><strong>Property Number:</strong> ${propertyNumber}</p>
                                        <p class="mb-1 small"><strong>Serial Number:</strong> ${serialNumber}</p>
                                        <p class="mb-1 small"><strong>Brand/Model:</strong> ${brand}${model ? ' ' + model : ''}</p>
                                        <p class="mb-1 small"><strong>Assigned to:</strong> ${assignedTo}</p>
                                        <p class="mb-0 small"><strong>Location:</strong> ${location}</p>
                                    </div>
                                </div>
                                ${bulkAssessmentMode ? `
                                <div class="form-check ms-2">
                                    <input class="form-check-input" type="checkbox" ${isSelected ? 'checked' : ''} onclick="event.stopPropagation()">
                                </div>` : ''}
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            $('#equipmentResults').html(html);
        }
        
        function selectAllEquipment() {
            $('#equipmentResults .equipment-card').each(function() {
                const equipmentId = parseInt($(this).data('equipment-id'));
                if (!selectedEquipment.includes(equipmentId)) {
                    $(this).addClass('selected');
                    $(this).find('input[type="checkbox"]').prop('checked', true);
                    selectedEquipment.push(equipmentId);
                }
            });
            
            $('#proceedToDetails').prop('disabled', false);
            updateSelectedCount();
            updateProceedButton();
        }
        
        function deselectAllEquipment() {
            $('#equipmentResults .equipment-card').removeClass('selected');
            $('#equipmentResults input[type="checkbox"]').prop('checked', false);
            selectedEquipment = [];
            
            $('#proceedToDetails').prop('disabled', true);
            updateSelectedCount();
            updateProceedButton();
        }
        
        function updateProceedButton() {
            const proceedButton = $('#proceedToDetails');
            if (bulkAssessmentMode && selectedEquipment.length > 1) {
                proceedButton.html(`<span class="material-icons">info</span> Configure Bulk Assessment (${selectedEquipment.length} items)`);
            } else {
                proceedButton.html(`<span class="material-icons">info</span> Configure Assessment Details`);
            }
        }
        
        function updateBulkAssessmentSummary() {
            // Get equipment details and clients for selected items
            let equipmentList = [];
            let clientLocationMap = new Map();
            
            selectedEquipment.forEach(equipmentId => {
                const card = $(`.equipment-card[data-equipment-id="${equipmentId}"]`);
                const equipmentType = card.find('h6').text().split(' - ')[0] || 'Unknown Equipment';
                const propertyNumberText = card.find('small:contains("Property Number:")').text();
                const propertyNumber = propertyNumberText ? propertyNumberText.replace('Property Number: ', '').trim() : 'No Property Number';
                const clientName = card.find('p:contains("Assigned to:")').text().replace('Assigned to: ', '').trim();
                const location = card.find('p:contains("Location:")').text().replace('Location: ', '').trim() || 'Unknown Location';
                
                // Only add to list if we have valid equipment type
                if (equipmentType && equipmentType !== 'Unknown Equipment') {
                    equipmentList.push(`${equipmentType} (${propertyNumber || 'No Property Number'})`);
                } else {
                    equipmentList.push(`Equipment ID ${equipmentId} (${propertyNumber || 'No Property Number'})`);
                }
                
                // Add client with location to map if valid
                if (clientName && clientName !== 'N/A' && clientName !== '') {
                    if (!clientLocationMap.has(clientName)) {
                        clientLocationMap.set(clientName, new Set());
                    }
                    clientLocationMap.get(clientName).add(location);
                }
            });
            
            const clientsArray = Array.from(clientLocationMap.keys());
            const clientsWithLocations = Array.from(clientLocationMap.entries())
                .map(([clientName, locations]) => {
                    const locationList = Array.from(locations).join(', ');
                    return `${clientName} (${locationList})`;
                });
            
            const summaryHtml = `
                <div class="mb-3">
                    <strong>Bulk Assessment Mode:</strong> ${selectedEquipment.length} equipment selected
                </div>
                <div class="mb-2">
                    <small class="text-muted">Equipment List:</small>
                    <ul class="list-unstyled ms-3 small">
                        ${equipmentList.map(item => `<li>• ${item}</li>`).join('')}
                    </ul>
                </div>
            `;
            
            $('#selectedEquipmentSummary').html(summaryHtml);
            
            // Show clients summary with locations
            if (clientsArray.length > 0) {
                $('#clientsList').html(clientsWithLocations.join('; '));
                $('#clientsSummary').show();
                
                // Store clients for use in save function
                window.currentAssessmentClients = clientsArray;
            } else {
                $('#clientsSummary').hide();
                window.currentAssessmentClients = [];
            }
            
            // Auto-populate from the first selected equipment
            const firstEquipmentId = selectedEquipment[0];
            populateClientInformationFromId(firstEquipmentId);
        }
        
        function selectEquipment(equipmentId) {
            const card = $(`[data-equipment-id="${equipmentId}"]`);
            
            if (!bulkAssessmentMode) {
                // Single mode: only allow one selection at a time
                if (card.hasClass('selected')) {
                    // Deselect if already selected
                    card.removeClass('selected');
                    selectedEquipment = [];
                } else {
                    // Deselect all other equipment first
                    $('#equipmentResults .equipment-card').removeClass('selected');
                    selectedEquipment = [];
                    
                    // Select only this equipment
                    card.addClass('selected');
                    selectedEquipment = [equipmentId];
                }
            } else {
                // Bulk mode: allow multiple selections
                if (card.hasClass('selected')) {
                    // Deselect
                    card.removeClass('selected');
                    selectedEquipment = selectedEquipment.filter(id => id !== equipmentId);
                } else {
                    // Select
                    card.addClass('selected');
                    selectedEquipment.push(equipmentId);
                }
            }
            
            $('#proceedToDetails').prop('disabled', selectedEquipment.length === 0);
            
            // Update selected count for bulk mode
            updateSelectedCount();
            
            // Update proceed button text based on mode
            updateProceedButton();
        }
        
        function populateClientInformation() {
            if (selectedEquipment.length === 0) return;
            
            $.ajax({
                url: '../api/v1/equipment_details.php',
                method: 'POST',
                data: { equipment_ids: JSON.stringify(selectedEquipment) },
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        const firstEquipment = response.data[0];
                        
                        // Auto-populate the form fields based on assessment mode
                        let clientLocationMap = new Map();
                        
                        if (bulkAssessmentMode) {
                            // Bulk mode: Show all unique client names with their locations
                            
                            // Create map of clients to their locations
                            response.data.forEach(eq => {
                                const clientName = eq.employee_name;
                                const location = eq.site_name || 'Unknown Location';
                                
                                if (clientName && clientName !== 'N/A' && clientName !== '') {
                                    if (!clientLocationMap.has(clientName)) {
                                        clientLocationMap.set(clientName, new Set());
                                    }
                                    clientLocationMap.get(clientName).add(location);
                                }
                            });
                            
                            if (clientLocationMap.size > 0) {
                                const clientsHtml = Array.from(clientLocationMap.entries()).map(([clientName, locations], index) => {
                                    const locationList = Array.from(locations).join(', ');
                                    const shortLocation = locationList.length > 25 ? locationList.substring(0, 25) + '...' : locationList;
                                    
                                    return `<div class="client-name-item mb-2">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                            <span class="material-icons text-white" style="font-size: 16px;">person</span>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="fw-bold text-dark mb-1">${clientName}</div>
                                                        <div class="small text-muted d-flex align-items-center" title="${locationList}">
                                                            <span class="material-icons me-1" style="font-size: 14px;">location_on</span>
                                                            <span>${shortLocation}</span>
                                                        </div>
                                                    </div>
                                                    <div class="text-muted small">#${index + 1}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>`;
                                }).join('');
                                
                                $('#bulkClientsList').html(clientsHtml);
                                
                                // Store for form submission - just the client names
                                window.currentAssessmentClients = Array.from(clientLocationMap.keys());
                            } else {
                                $('#bulkClientsList').html('<div class="text-muted">No client names or locations found in selected equipment</div>');
                            }
                        } else {
                            // Single mode: Show first client name only
                            const firstEquipment = response.data[0];
                            $('#client_name').val(firstEquipment.employee_name || '');
                        }
                        
                        // Map database division values to dropdown options
                        const divisionMapping = {
                            'RICTMS': 'RICTMS',
                            'ICTMS': 'RICTMS',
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
                            'Operations': 'Administrative Division'  // Default mapping for Operations
                        };
                        
                        // Set dropdown values with mapping
                        const mappedDivision = divisionMapping[firstEquipment.division] || firstEquipment.division || '';
                        $('#office_name').val(mappedDivision);
                        $('#office_location').val(firstEquipment.site_name || '');
                        
                        // Update the equipment summary
                        const equipmentNames = response.data.map(eq => {
                            const equipmentType = eq.equipment_type || eq.category || 'Unknown Equipment';
                            const propertyNumber = eq.property_number || eq.serial_number || 'No Property Number';
                            return `${equipmentType} (${propertyNumber})`;
                        }).join(', ');
                        $('#selectedEquipmentSummary').text(equipmentNames);
                        
                        // Update clients summary
                        if (bulkAssessmentMode && clientLocationMap.size > 0) {
                            // For bulk mode, show clients with their locations
                            const clientSummary = Array.from(clientLocationMap.entries())
                                .map(([clientName, locations]) => {
                                    const locationList = Array.from(locations).join(', ');
                                    return `${clientName} (${locationList})`;
                                })
                                .join('; ');
                            
                            $('#clientsList').html(clientSummary);
                            $('#clientsSummary').show();
                        } else {
                            // For single mode, just show client names
                            const uniqueClients = [...new Set(response.data
                                .map(eq => eq.employee_name)
                                .filter(name => name && name !== 'N/A' && name !== ''))];
                            
                            if (uniqueClients.length > 0) {
                                $('#clientsList').text(uniqueClients.join(', '));
                                $('#clientsSummary').show();
                                window.currentAssessmentClients = uniqueClients;
                            } else {
                                $('#clientsSummary').hide();
                                window.currentAssessmentClients = [];
                            }
                            
                            // Add some debugging
                            debugLog('Equipment data:', firstEquipment);
                            debugLog('Original division:', firstEquipment.division);
                            debugLog('Mapped division:', mappedDivision);
                            debugLog('Site name:', firstEquipment.site_name);
                            debugLog('Clients involved:', uniqueClients);
                        }
                    }
                }
            });
        }
        
        function populateClientInformationFromId(equipmentId) {
            $.ajax({
                url: '../api/v1/equipment_details.php',
                method: 'POST',
                data: { equipment_ids: JSON.stringify([equipmentId]) },
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        const equipment = response.data[0];
                        
                        // Auto-populate the form fields (single mode only)
                        if (!bulkAssessmentMode) {
                            $('#client_name').val(equipment.employee_name || '');
                        }
                        
                        // Map database division values to dropdown options
                        const divisionMapping = {
                            'RICTMS': 'RICTMS',
                            'ICTMS': 'RICTMS',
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
                        
                        // Set dropdown values with mapping
                        const mappedDivision = divisionMapping[equipment.division] || equipment.division || '';
                        $('#office_name').val(mappedDivision);
                        $('#office_location').val(equipment.site_name || '');
                    }
                }
            });
        }
        
        // Functions for file preview
        function previewImage(input, equipmentId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $(`#preview_img_${equipmentId}`).attr('src', e.target.result);
                    $(`#image_preview_${equipmentId}`).show();
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                $(`#image_preview_${equipmentId}`).hide();
            }
        }
        
        function previewPDF(input, equipmentId) {
            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                $(`#pdf_name_${equipmentId}`).text(fileName);
                $(`#pdf_preview_${equipmentId}`).show();
            } else {
                $(`#pdf_preview_${equipmentId}`).hide();
            }
        }
        
        function saveAssessment() {
            // Validate that assessment details modal form is complete
            if (!$('#modalAssessmentForm')[0].checkValidity()) {
                alert('Please complete the assessment details first.');
                return;
            }
            
            // Collect assessment header data from modal form
            const assessmentDate = $('#modal_assessment_date').val();
            const assessmentType = $('#modal_assessment_type').val();
            const assessorName = $('#modal_assessor_name').val();
            
            // Collect client information based on mode
            let clientName = '';
            let officeName = '';
            let officeLocation = '';
            let clientsInvolved = [];
            
            if (bulkAssessmentMode) {
                // For bulk mode, use the stored clients array
                clientsInvolved = window.currentAssessmentClients || [];
                
                // For main client fields, use the first client or a combined value
                if (clientsInvolved.length > 0) {
                    clientName = clientsInvolved.length === 1 ? clientsInvolved[0] : `Multiple Clients (${clientsInvolved.length})`;
                } else {
                    clientName = 'Multiple Clients';
                }
                
                // Use "Multiple Offices" or get from first equipment for office details
                officeName = 'Multiple Offices/Divisions';
                officeLocation = 'Multiple Locations';
                
                // If we don't have stored clients, collect from equipment cards
                if (clientsInvolved.length === 0) {
                    selectedEquipment.forEach(function(equipmentId) {
                        const card = $(`.equipment-card[data-equipment-id="${equipmentId}"]`);
                        const cardClientName = card.find('p:contains("Assigned to:")').text().replace('Assigned to: ', '').trim();
                        
                        if (cardClientName && cardClientName !== 'N/A' && !clientsInvolved.includes(cardClientName)) {
                            clientsInvolved.push(cardClientName);
                        }
                    });
                }
            } else {
                // For single mode, get from modal form
                clientName = $('#modal_client_name').val() || $('#modalClientNameDisplay').text();
                officeName = $('#modal_office_name').val() || $('#modalOfficeNameDisplay').text();
                officeLocation = $('#modal_office_location').val() || $('#modalOfficeLocationDisplay').text();
                
                // Add single client to the clients involved array
                if (clientName && clientName !== 'N/A') {
                    clientsInvolved = [clientName];
                }
            }
            
            // Validate required fields
            if (!assessmentDate || !assessmentType || !assessorName) {
                alert('Please fill in all required assessment details.');
                return;
            }
            
            if (!clientName) {
                alert('Client name is required.');
                return;
            }
            
            // Collect equipment assessments data
            const equipmentAssessments = [];
            let hasValidAssessments = false;
            
            selectedEquipment.forEach(function(equipmentId) {
                // Assessment findings and recommendations
                const findings = $(`#findings_${equipmentId}`).val();
                const recommendations = $(`#recommendations_${equipmentId}`).val();
                const assessment = $(`#assessment_${equipmentId}`).val();
                
                // Status fields
                const status = $(`#status_${equipmentId}`).val();
                const statusBefore = $(`#status_before_${equipmentId}`).val();
                const statusAfter = $(`#status_after_${equipmentId}`).val();
                
                // Additional assessment fields
                const estimatedCost = $(`#estimated_cost_${equipmentId}`).val();
                const notes = $(`#notes_${equipmentId}`).val();
                
                // Equipment info fields for database compatibility
                const category = $(`#category_${equipmentId}`).val();
                const unitName = $(`#unitName_${equipmentId}`).val();
                const model = $(`#model_${equipmentId}`).val();
                const serialNumber = $(`#serialNumber_${equipmentId}`).val();
                const propertyNumber = $(`#propertyNumber_${equipmentId}`).val();
                const inventoryEquipmentId = $(`#inventory_equipment_id_${equipmentId}`).val();
                
                // Validate that at least findings are provided
                if (findings && findings.trim() !== '') {
                    hasValidAssessments = true;
                }
                
                equipmentAssessments.push({
                    inventory_equipment_id: inventoryEquipmentId || equipmentId,
                    // Assessment fields
                    assessment_findings: findings || '',
                    recommendations: recommendations || '',
                    // Status fields
                    status: status || '',
                    status_before: statusBefore || '',
                    status_after: statusAfter || '',
                    // Additional fields
                    estimated_cost: estimatedCost || null,
                    notes: notes || '',
                    // Equipment info for database compatibility
                    category: category || '',
                    unitName: unitName || '',
                    model: model || '',
                    serialNumber: serialNumber || '',
                    propertyNumber: propertyNumber || ''
                });
            });
            
            if (!hasValidAssessments) {
                alert('Please provide assessment findings for at least one equipment.');
                return;
            }
            
            // Prepare FormData for submission
            const assessmentData = new FormData();
            
            // Add main assessment data matching database structure
            assessmentData.append('assessment_date', assessmentDate);
            assessmentData.append('client_name', clientName);
            assessmentData.append('office_name', officeName);
            assessmentData.append('office_location', officeLocation);
            assessmentData.append('assessment_type', assessmentType);
            assessmentData.append('overall_status', 'In Progress'); // Default status
            assessmentData.append('assessor_name', assessorName);
            assessmentData.append('created_by', <?php echo $userId; ?>);
            
            // Add clients_involved as JSON string
            assessmentData.append('clients_involved', JSON.stringify(clientsInvolved));
            
            // Add equipment data
            assessmentData.append('selected_equipment', JSON.stringify(selectedEquipment));
            assessmentData.append('equipment_assessments', JSON.stringify(equipmentAssessments));
            
            // Add files for each equipment
            selectedEquipment.forEach(function(equipmentId) {
                const imageFile = $(`#assessment_image_${equipmentId}`)[0]?.files[0];
                const pdfFile = $(`#assessment_pdf_${equipmentId}`)[0]?.files[0];
                
                if (imageFile) {
                    assessmentData.append(`assessment_image_${equipmentId}`, imageFile);
                }
                if (pdfFile) {
                    assessmentData.append(`assessment_pdf_${equipmentId}`, pdfFile);
                }
            });
            
            // Show confirmation for bulk assessments
            if (bulkAssessmentMode && clientsInvolved.length > 1) {
                const clientsList = clientsInvolved.join(', ');
                const confirmMessage = `This bulk assessment involves ${clientsInvolved.length} clients:\n\n${clientsList}\n\nAll client names will be included in the assessment record.\n\nContinue with saving?`;
                if (!confirm(confirmMessage)) {
                    return;
                }
            }
            
            // Show loading state
            const saveButton = $('button[onclick="saveAssessment()"]');
            const originalText = saveButton.html();
            saveButton.prop('disabled', true).html('<span class="material-icons me-1">hourglass_empty</span>Saving...');
            
            // Submit the assessment
            $.ajax({
                url: '../api/v1/assessment_add.php',
                method: 'POST',
                data: assessmentData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    debugLog('📤 Submitting assessment data...');
                    debugLog('🔧 Selected equipment:', selectedEquipment);
                    debugLog('📋 Equipment assessments:', equipmentAssessments);
                    debugLog('👤 Client name:', clientName);
                    debugLog('🏢 Office name:', officeName);
                    debugLog('📍 Office location:', officeLocation);
                    debugLog('👥 Clients involved:', clientsInvolved);
                    
                    // Log FormData contents (for debugging)
                    debugLog('📦 FormData contents:');
                    for (let pair of assessmentData.entries()) {
                        debugLog(`  ${pair[0]}:`, pair[1]);
                    }
                },
                success: function(response) {
                    saveButton.prop('disabled', false).html(originalText);
                    debugLog('📡 Assessment API response:', response);
                    debugLog('📊 Response type:', typeof response);
                    debugLog('📋 Response details:', JSON.stringify(response, null, 2));
                    
                    // Parse response if it's a string
                    if (typeof response === 'string') {
                        try {
                            response = JSON.parse(response);
                            debugLog('📝 Parsed response:', response);
                        } catch (e) {
                            debugError('❌ Failed to parse response:', e);
                            debugError('🔤 Raw response:', response);
                            alert('Error: Invalid response from server');
                            return;
                        }
                    }
                    
                    if (response.success) {
                        let successMessage = 'Assessment saved successfully!';
                        
                        if (bulkAssessmentMode && clientsInvolved.length > 1) {
                            successMessage += `\n\nBulk Assessment Details:`;
                            successMessage += `\n• Equipment assessed: ${selectedEquipment.length}`;
                            successMessage += `\n• Clients involved: ${clientsInvolved.length}`;
                            successMessage += `\n• Client names: ${clientsInvolved.join(', ')}`;
                        } else {
                            successMessage += `\n\nAssessment Details:`;
                            successMessage += `\n• Client: ${clientName}`;
                            successMessage += `\n• Equipment assessed: ${selectedEquipment.length}`;
                        }
                        
                        successMessage += '\n\n✅ Inventory has been updated with assessment results.';
                        successMessage += '\n\nWould you like to print the assessment report now?';
                        
                        // Show confirmation dialog for printing
                        if (confirm(successMessage)) {
                            // User wants to print - open print page with auto-print
                            const assessmentId = response.assessment_id || response.id;
                            if (assessmentId) {
                                const printUrl = `print_assessment.php?id=${encodeURIComponent(assessmentId)}&auto_print=true`;
                                window.open(printUrl, '_blank');
                                // Still redirect to assessment list after opening print
                                setTimeout(() => {
                                    window.location.href = 'myassessment.php';
                                }, 1000);
                            } else {
                                // If no assessment ID, just redirect
                                window.location.href = 'myassessment.php';
                            }
                        } else {
                            // User doesn't want to print - just redirect
                            window.location.href = 'myassessment.php';
                        }
                    } else {
                        debugError('❌ Assessment save failed');
                        debugError('📄 Error message:', response.message);
                        debugError('🔍 Full error response:', response);
                        
                        let errorMessage = 'Error saving assessment:\n\n';
                        errorMessage += response.message || 'Unknown error occurred';
                        
                        // Add additional error details if available
                        if (response.error_details) {
                            errorMessage += '\n\nDetails: ' + response.error_details;
                        }
                        if (response.sql_error) {
                            errorMessage += '\n\nDatabase Error: ' + response.sql_error;
                        }
                        
                        alert(errorMessage);
                    }
                },
                error: function(xhr, status, error) {
                    saveButton.prop('disabled', false).html(originalText);
                    debugError('AJAX Error:', error);
                    debugError('Response:', xhr.responseText);
                    debugError('Status:', status);
                    
                    let errorMessage = 'Error saving assessment. ';
                    try {
                        const errorResponse = JSON.parse(xhr.responseText);
                        errorMessage += errorResponse.message || 'Unknown error occurred.';
                    } catch (e) {
                        errorMessage += 'Server error occurred. Check console for details.';
                    }
                    
                    alert(errorMessage);
                }
            });
        }
        
        // Load assessment forms when equipment is selected and step 3 is reached
        function loadAssessmentForms() {
            if (selectedEquipment.length === 0) return;
            
            $.ajax({
                url: '../api/v1/equipment_details.php',
                method: 'POST',
                data: { equipment_ids: JSON.stringify(selectedEquipment) },
                success: function(response) {
                    if (response.success) {
                        let html = '';
                        response.data.forEach(function(equipment) {
                            html += generateAssessmentForm(equipment);
                        });
                        $('#selectedEquipmentDetails').html(html);
                    }
                }
            });
        }
        
        function generateAssessmentForm(equipment) {
            return `
                <div class="card mb-3">
                    <div class="card-header">
                        <h6 class="mb-0">${equipment.equipment_type} - ${equipment.property_number}</h6>
                        <small class="text-muted">${equipment.brand} ${equipment.model} | Assigned to: ${equipment.employee_name}</small>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Current Status</label>
                                <input type="text" class="form-control" value="${equipment.status}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status After Assessment</label>
                                <select class="form-select" id="status_after_${equipment.id}">
                                    <option value="Serviceable">Serviceable</option>
                                    <option value="Unserviceable">Unserviceable</option>
                                    <option value="For Repair">For Repair</option>
                                    <option value="For Disposal">For Disposal</option>
                                    <option value="Missing">Missing</option>
                                    <option value="Under Maintenance">Under Maintenance</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Priority Level</label>
                                <select class="form-select" id="priority_${equipment.id}">
                                    <option value="Low">Low</option>
                                    <option value="Medium" selected>Medium</option>
                                    <option value="High">High</option>
                                    <option value="Critical">Critical</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Estimated Cost (₱)</label>
                                <input type="number" class="form-control" id="estimated_cost_${equipment.id}" placeholder="0.00" step="0.01" min="0">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Assessment Findings</label>
                                <textarea class="form-control" id="findings_${equipment.id}" rows="3" placeholder="Describe the current condition and any issues found..."></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Recommendations</label>
                                <textarea class="form-control" id="recommendations_${equipment.id}" rows="3" placeholder="Provide recommendations for improvement or action needed..."></textarea>
                            </div>
                            
                            <!-- Assessment Attachments Section -->
                            <div class="col-md-12">
                                <hr class="my-3">
                                <h6 class="mb-3"><i class="material-icons me-1">attach_file</i>Assessment Attachments</h6>
                                <p class="text-muted small">Upload supporting documents for this equipment assessment</p>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Assessment Image</label>
                                <input type="file" class="form-control" id="assessment_image_${equipment.id}" accept="image/*" onchange="previewImage(this, ${equipment.id})">
                                <small class="text-muted">Upload photos showing equipment condition (JPG, PNG, GIF)</small>
                                <div id="image_preview_${equipment.id}" class="mt-2" style="display: none;">
                                    <img id="preview_img_${equipment.id}" src="" alt="Image Preview" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px; padding: 5px;">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Assessment PDF Report</label>
                                <input type="file" class="form-control" id="assessment_pdf_${equipment.id}" accept=".pdf" onchange="previewPDF(this, ${equipment.id})">
                                <small class="text-muted">Upload detailed assessment report in PDF format</small>
                                <div id="pdf_preview_${equipment.id}" class="mt-2" style="display: none;">
                                    <div class="alert alert-info d-flex align-items-center">
                                        <i class="material-icons me-2">picture_as_pdf</i>
                                        <span id="pdf_name_${equipment.id}"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        // New functions for equipment modal and legacy mode
        function openAddEquipmentModal(searchQuery = '') {
            debugLog('Opening add equipment modal with search query:', searchQuery);
            
            // Pre-fill serial number or property number if provided in search
            if (searchQuery) {
                // Try to determine if it's a serial number or property number
                if (searchQuery.length > 8) {
                    $('#modal_serial_number').val(searchQuery);
                } else {
                    $('#modal_property_number').val(searchQuery);
                }
            }
            
            // Use Bootstrap 5 modal syntax
            var addModal = new bootstrap.Modal(document.getElementById('addEquipmentModal'));
            addModal.show();
        }
    </script>

    <!-- Add Equipment Modal -->
    <div class="modal fade" id="addEquipmentModal" tabindex="-1" aria-labelledby="addEquipmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #ef6c00; color: white;">
                    <h5 class="modal-title" id="addEquipmentModalLabel">
                        <i class="material-icons me-2">computer</i>Add Equipment to Inventory
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="quickAddEquipmentForm">
                        <div class="alert alert-info">
                            <i class="material-icons me-2">info</i>
                            <strong>Quick Add:</strong> Fill in the equipment information to add to inventory, then it will be available for assessment.
                        </div>
                        
                        <!-- Basic Equipment Information -->
                        <h6 class="mb-3 text-primary"><i class="material-icons me-1">computer</i>Equipment Information</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="modal_equipment_type" class="form-label"><b>Equipment Type</b> <span class="text-danger">*</span></label>
                                <select class="form-select" id="modal_equipment_type" required>
                                    <option value="">Select Type</option>
                                    <option value="Desktop Computer">Desktop Computer</option>
                                    <option value="Laptop">Laptop</option>
                                    <option value="Monitor">Monitor</option>
                                    <option value="Printer">Printer</option>
                                    <option value="Scanner">Scanner</option>
                                    <option value="Network Equipment">Network Equipment</option>
                                    <option value="Server">Server</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="modal_acquisition_type" class="form-label"><b>Acquisition Type</b></label>
                                <select class="form-select" id="modal_acquisition_type">
                                    <option value="Procurement">Procurement</option>
                                    <option value="Donation">Donation</option>
                                    <option value="Transfer">Transfer</option>
                                    <option value="Lease">Lease</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="modal_brand" class="form-label"><b>Brand</b></label>
                                <input type="text" class="form-control" id="modal_brand" placeholder="e.g., Dell, HP, Lenovo">
                            </div>
                            <div class="col-md-4">
                                <label for="modal_model" class="form-label"><b>Model</b></label>
                                <input type="text" class="form-control" id="modal_model" placeholder="e.g., OptiPlex 7090">
                            </div>
                            <div class="col-md-4">
                                <label for="modal_date_acquisition" class="form-label"><b>Date of Acquisition</b></label>
                                <input type="date" class="form-control" id="modal_date_acquisition">
                            </div>
                        </div>

                        <!-- Identification -->
                        <h6 class="mb-3 text-primary"><i class="material-icons me-1">badge</i>Identification</h6>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="modal_property_number" class="form-label"><b>Property Number</b> <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="modal_property_number" required>
                            </div>
                            <div class="col-md-4">
                                <label for="modal_serial_number" class="form-label"><b>Serial Number</b> <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="modal_serial_number" required>
                            </div>
                            <div class="col-md-4">
                                <label for="modal_computer_hostname" class="form-label"><b>Computer/Hostname</b></label>
                                <input type="text" class="form-control" id="modal_computer_hostname" placeholder="Computer name">
                            </div>
                        </div>

                        <!-- Assignment Information -->
                        <h6 class="mb-3 text-primary"><i class="material-icons me-1">person</i>Assignment Information</h6>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="modal_employee_name" class="form-label"><b>Assigned Employee</b></label>
                                <input type="text" class="form-control" id="modal_employee_name" placeholder="Employee name">
                            </div>
                            <div class="col-md-4">
                                <label for="modal_ad_user" class="form-label"><b>AD User</b></label>
                                <input type="text" class="form-control" id="modal_ad_user" placeholder="Active Directory username">
                            </div>
                            <div class="col-md-4">
                                <label for="modal_position" class="form-label"><b>Position</b></label>
                                <input type="text" class="form-control" id="modal_position" placeholder="Job position">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="modal_site_name" class="form-label"><b>Site/Location</b></label>
                                <select class="form-select" id="modal_site_name">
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
                            <div class="col-md-4">
                                <label for="modal_division" class="form-label"><b>Division/Section</b></label>
                                <select class="form-select" id="modal_division">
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
                            <div class="col-md-4">
                                <label for="modal_program_section" class="form-label"><b>Program/Section</b></label>
                                <input type="text" class="form-control" id="modal_program_section" placeholder="Program or section">
                            </div>
                        </div>

                        <!-- Technical Specifications -->
                        <h6 class="mb-3 text-primary"><i class="material-icons me-1">memory</i>Technical Specifications</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="modal_operating_system" class="form-label"><b>Operating System</b></label>
                                <select class="form-select" id="modal_operating_system">
                                    <option value="">Select OS</option>
                                    <option value="Windows 11 Pro">Windows 11 Pro</option>
                                    <option value="Windows 10 Pro">Windows 10 Pro</option>
                                    <option value="Windows 11 Home">Windows 11 Home</option>
                                    <option value="Windows 10 Home">Windows 10 Home</option>
                                    <option value="macOS">macOS</option>
                                    <option value="Ubuntu">Ubuntu</option>
                                    <option value="Other Linux">Other Linux</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="modal_administration_type" class="form-label"><b>Administration Type</b></label>
                                <select class="form-select" id="modal_administration_type">
                                    <option value="Standard User">Standard User</option>
                                    <option value="Administrator">Administrator</option>
                                    <option value="Power User">Power User</option>
                                    <option value="Guest">Guest</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="modal_processor" class="form-label"><b>Processor</b></label>
                                <input type="text" class="form-control" id="modal_processor" placeholder="e.g., Intel Core i7-11700 @ 2.50GHz">
                            </div>
                            <div class="col-md-6">
                                <label for="modal_ram_gb" class="form-label"><b>RAM (GB)</b></label>
                                <select class="form-select" id="modal_ram_gb">
                                    <option value="">Select RAM</option>
                                    <option value="4">4 GB</option>
                                    <option value="8">8 GB</option>
                                    <option value="16">16 GB</option>
                                    <option value="32">32 GB</option>
                                    <option value="64">64 GB</option>
                                    <option value="128">128 GB</option>
                                </select>
                            </div>
                        </div>

                        <!-- Network Information -->
                        <h6 class="mb-3 text-primary"><i class="material-icons me-1">network_wifi</i>Network Information</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="modal_lan_mac_address" class="form-label"><b>LAN MAC Address</b></label>
                                <input type="text" class="form-control" id="modal_lan_mac_address" placeholder="e.g., 00:1B:44:11:3A:B7">
                            </div>
                            <div class="col-md-6">
                                <label for="modal_wireless_mac_address" class="form-label"><b>Wireless MAC Address</b></label>
                                <input type="text" class="form-control" id="modal_wireless_mac_address" placeholder="e.g., 00:1B:44:11:3A:B8">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="modal_domain_name" class="form-label"><b>Domain Name</b></label>
                                <input type="text" class="form-control" id="modal_domain_name" placeholder="e.g., dswd5.local">
                            </div>
                            <div class="col-md-6">
                                <label for="modal_device_custodian" class="form-label"><b>Device Custodian</b></label>
                                <input type="text" class="form-control" id="modal_device_custodian" placeholder="Custodian name">
                            </div>
                        </div>

                        <!-- Software Information -->
                        <h6 class="mb-3 text-primary"><i class="material-icons me-1">apps</i>Software Information</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="modal_office_product_key" class="form-label"><b>Office Product Key</b></label>
                                <input type="text" class="form-control" id="modal_office_product_key" placeholder="Microsoft Office product key">
                            </div>
                            <div class="col-md-6">
                                <label for="modal_office_email_account" class="form-label"><b>Office Email Account</b></label>
                                <input type="email" class="form-control" id="modal_office_email_account" placeholder="email@dswd5.com">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="modal_os_product_key" class="form-label"><b>OS Product Key</b></label>
                                <input type="text" class="form-control" id="modal_os_product_key" placeholder="Windows product key">
                            </div>
                            <div class="col-md-6">
                                <label for="modal_endpoint_security" class="form-label"><b>Endpoint Security</b></label>
                                <input type="text" class="form-control" id="modal_endpoint_security" placeholder="Security software">
                            </div>
                        </div>

                        <!-- Security & Configuration -->
                        <h6 class="mb-3 text-primary"><i class="material-icons me-1">security</i>Security & Configuration</h6>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="modal_with_xdr">
                                    <label class="form-check-label" for="modal_with_xdr">
                                        <b>With XDR</b>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="modal_with_naming_convention">
                                    <label class="form-check-label" for="modal_with_naming_convention">
                                        <b>With Naming Convention</b>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="modal_os_update">
                                    <label class="form-check-label" for="modal_os_update">
                                        <b>OS Update</b>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Status & Notes -->
                        <h6 class="mb-3 text-primary"><i class="material-icons me-1">info</i>Status & Notes</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="modal_status" class="form-label"><b>Status</b></label>
                                <select class="form-select" id="modal_status">
                                    <option value="Serviceable">Serviceable</option>
                                    <option value="Unserviceable">Unserviceable</option>
                                    <option value="For Repair">For Repair</option>
                                    <option value="For Disposal">For Disposal</option>
                                    <option value="Missing">Missing</option>
                                    <option value="Under Maintenance">Under Maintenance</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <!-- Empty column for balance -->
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="modal_remarks" class="form-label"><b>Remarks</b></label>
                            <textarea class="form-control" id="modal_remarks" rows="3" placeholder="Additional notes or remarks about the equipment"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveQuickEquipment" style="background-color: #ef6c00; border-color: #ef6c00;">
                        <i class="material-icons me-1" style="font-size: 16px;">save</i>Save & Use for Assessment
                    </button>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center text-muted py-3 small">
        &copy; <?php echo date('Y'); ?> DSWD FO5 ICTMS Productivity Enablement Team | Empowered by 
        <span class="empowerex-footer">EMPOWEREX</span>
    </footer>
</body>
</html>

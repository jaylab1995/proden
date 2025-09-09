<?php
// itassess/myassessment.php
// This file is part of the DSWD FO5 ICTMS project.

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

// Get user data from session
$userId = isset($_SESSION['user']['employee']['id']) ? $_SESSION['user']['employee']['id'] : 0;

// Handle full name (could be string or array)
$fullName = '';
if (isset($_SESSION['user']['employee']['full_name'])) {
    $fullName = is_array($_SESSION['user']['employee']['full_name']) 
        ? implode(' ', $_SESSION['user']['employee']['full_name']) 
        : $_SESSION['user']['employee']['full_name'];
} elseif (isset($_SESSION['user']['name'])) {
    $fullName = is_array($_SESSION['user']['name']) 
        ? implode(' ', $_SESSION['user']['name']) 
        : $_SESSION['user']['name'];
} elseif (isset($_SESSION['full_name'])) {
    $fullName = is_array($_SESSION['full_name']) 
        ? implode(' ', $_SESSION['full_name']) 
        : $_SESSION['full_name'];
}

// Handle position (could be string or array)
$position = '';
if (isset($_SESSION['user']['employee']['position'])) {
    $position = is_array($_SESSION['user']['employee']['position']) 
        ? implode(', ', $_SESSION['user']['employee']['position']) 
        : $_SESSION['user']['employee']['position'];
} elseif (isset($_SESSION['user']['position'])) {
    $position = is_array($_SESSION['user']['position']) 
        ? implode(', ', $_SESSION['user']['position']) 
        : $_SESSION['user']['position'];
}

// Default fallbacks
if (empty($fullName)) {
    $fullName = 'Assessment User';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Assessments | Productivity Enablement Team | DSWD FO5 ICTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
        .material-icons { 
            vertical-align: middle; 
            color: #ef6c00; 
        }
        .header {
            background: #fff;
            color: #ef6c00;
            padding: 1rem 1.5rem;
        }
        .header img {
            filter: none;
        }

        .form-control, .form-select {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }

        .form-control:focus, .form-select:focus {
            background-color: #fff;
            border-color: #ef6c00;
            box-shadow: 0 0 0 0.25rem rgba(239, 108, 0, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: #374151;
        }

        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: none;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
        }
        
        .card-body {
            background-color: #ffffff;
        }
        
        .row.mb-3 {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 0 0 1rem 0;
        }

        .table {
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            width: 100% !important;
        }
        
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        
        #assessmentsTable {
            width: 100% !important;
        }
        
        .table th {
            background-color: #f8f9fa;
            color: #333;
            font-weight: 600;
            white-space: nowrap;
        }
        .action-buttons .material-icons {
            font-size: 20px;
        }
        .action-buttons .btn-link {
            padding: 0.25rem 0.5rem;
        }
        .badge {
            font-weight: 500;
            padding: 0.5em 0.75em;
        }
        .btn-primary {
            background-color: #ef6c00;
            border-color: #ef6c00;
        }
        .btn-primary:hover {
            background-color: #ffa726;
            border-color: #ffa726;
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
        .status-badge {
            padding: 0.25em 0.5em;
            border-radius: 4px;
            font-size: 0.875rem;
        }
        .status-serviceable { 
            background: #28a745 !important; 
            color: white !important; 
        }
        .status-unserviceable { 
            background: #dc3545 !important; 
            color: white !important; 
        }
        .status-for-repair { 
            background: #ffc107 !important; 
            color: #212529 !important; 
        }
        .status-for-disposal { 
            background: #6c757d !important; 
            color: white !important; 
        }
        .status-missing { 
            background: #fd7e14 !important; 
            color: white !important; 
        }
        .status-under-maintenance { 
            background: #17a2b8 !important; 
            color: white !important; 
        }
        
        /* Small button styles for attachments */
        .btn-xs {
            padding: 0.125rem 0.25rem;
            font-size: 0.75rem;
            line-height: 1.2;
            border-radius: 0.2rem;
        }
        .btn-dswd {
            background-color: #ef6c00;
            border-color: #ef6c00;
            color: #fff;
        }
        .btn-dswd:hover {
            background-color: #d65600;
            border-color: #d65600;
            color: #fff;
        }
        .btn-dswd-outline {
            background-color: transparent;
            border-color: #ef6c00;
            color: #ef6c00;
        }
        .btn-dswd-outline:hover {
            background-color: #ef6c00;
            color: #fff;
        }
        .btn-dswd .material-icons,
        .btn-dswd-outline:hover .material-icons {
            color: #fff;
        }
        .btn-dswd-outline .material-icons {
            color: #ef6c00;
        }
        .btn-dswd-white {
            background-color: #fff;
            border-color: #ef6c00;
            color: #ef6c00;
        }
        .btn-dswd-white:hover {
            background-color: #fff3e0;
            border-color: #ef6c00;
            color: #ef6c00;
        }
        .btn-dswd-white .material-icons {
            color: #ef6c00;
        }
        .file-item {
            padding: 8px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-bottom: 8px;
            background: #fff;
        }
        .file-item:hover {
            background: #f8f9fa;
        }
        .file-icon {
            font-size: 24px;
            margin-right: 8px;
        }
        .file-name {
            font-weight: 500;
            color: #333;
        }
        .file-preview {
            max-width: 100px;
            height: auto;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .file-preview-container {
            width: 48px;
            height: 48px;
            border-radius: 4px;
            overflow: hidden;
            flex-shrink: 0;
            border: 1px solid #dee2e6;
        }
        .img-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        
        /* Timeline Styles */
        .timeline {
            position: relative;
            padding-left: 25px;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-left: 2px solid #e9ecef;
        }
        
        .timeline-item:last-child {
            border-left: none;
        }
        
        .timeline-marker {
            position: absolute;
            left: -7px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #6c757d;
            border: 2px solid white;
        }
        
        .timeline-marker.latest {
            background: #198754;
            width: 14px;
            height: 14px;
            left: -8px;
        }
        
        .timeline-content {
            margin-left: 15px;
        }
        
        .timeline-card {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 12px;
            background: white;
        }
        
        .timeline-card.latest {
            border-color: #198754;
            background: #f8fff8;
        }
        
        .timeline-card h6 {
            margin-bottom: 4px;
            font-size: 0.9rem;
        }
        
        .timeline-date {
            font-size: 0.75rem;
            color: #6c757d;
        }
        
        .compact-info {
            font-size: 0.8rem;
            line-height: 1.3;
        }
        
        .status-badge {
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 3px;
        }
        
        /* Modern Bulk Assessment Styles */
        .client-names-bulk {
            position: relative;
        }
        
        .client-names-bulk .btn-link {
            color: #0d6efd;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        .client-names-bulk .btn-link:hover {
            color: #0a58ca;
        }
        
        .client-names-bulk .material-icons {
            transition: transform 0.2s ease;
        }
        
        .client-names-bulk .btn-link:hover .material-icons {
            transform: scale(1.1);
        }
        
        /* Enhanced Modal Styles */
        .modal-xl .modal-dialog {
            max-width: 1200px;
        }
        
        .card.border-info {
            border-color: #0dcaf0 !important;
        }
        
        .card.border-success {
            border-color: #198754 !important;
        }
        
        /* Bulk Assessment Action Buttons */
        .btn-group .btn {
            transition: all 0.2s ease;
        }
        
        .btn-group .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* Client Cards in Modal */
        .card.border-info:hover {
            transform: translateY(-2px);
            transition: transform 0.2s ease;
            box-shadow: 0 4px 8px rgba(13, 202, 240, 0.2);
        }
        
        /* Spinner for loading states */
        .spinner-border.text-info {
            color: #0dcaf0 !important;
        }
        
        /* Enhanced badges */
        .badge.bg-info {
            background-color: #0dcaf0 !important;
        }
        
        /* Equipment Cards */
        .equipment-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }
        
        .equipment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .equipment-card .card-header {
            border-bottom: 2px solid #ef6c00;
        }
        
        .equipment-card .card-footer {
            border-top: 1px solid #e9ecef;
        }
        
        /* Equipment Detail Modal */
        .modal-xl .modal-dialog {
            max-width: 1200px;
        }
        
        /* Status badges for equipment */
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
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
        
        .status-for-repair, .status-for-replacement {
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
        
        .status-unknown {
            background-color: #f8f9fa;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }
        
        /* Enhanced equipment summary table */
        #modalEquipmentTable .btn-xs {
            padding: 2px 6px;
            font-size: 0.7rem;
        }
        
        /* Enhanced Bulk Assessment Styles */
        
        /* Enhanced Assessment Type Badges */
        .assessment-type-bulk {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            box-shadow: 0 4px 10px rgba(255, 107, 107, 0.3);
            border: none;
        }
        
        .assessment-type-single {
            background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
            color: white;
            box-shadow: 0 4px 10px rgba(78, 205, 196, 0.3);
            border: none;
        }
        
        /* Bulk Assessment Action Buttons */
        .bulk-actions {
            display: flex;
            gap: 0.25rem;
            flex-wrap: wrap;
        }
        
        .bulk-btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        
        .bulk-btn-secondary {
            background: linear-gradient(135deg, #ffa726 0%, #ff7043 100%);
            color: white;
            border: none;
        }
        
        .bulk-btn-info {
            background: linear-gradient(135deg, #26c6da 0%, #00acc1 100%);
            color: white;
            border: none;
        }
        
        /* Equipment Status Badges */
        .status-badge {
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        
        .status-working {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3);
        }
        
        .status-not-working {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(244, 67, 54, 0.3);
        }
        
        .status-for-repair {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(255, 152, 0, 0.3);
        }
        
        .status-maintenance {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3);
        }
        
        .status-unknown {
            background: linear-gradient(135deg, #9E9E9E 0%, #757575 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(158, 158, 158, 0.3);
        }
        
        /* Equipment Cards */
        .equipment-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.1);
        }
        
        .equipment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .equipment-card .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        /* Modal Enhancements */
        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
        }
        
        .modal-header {
            border-radius: 15px 15px 0 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        
        .modal-header h5 {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .modal-footer {
            border-top: 1px solid rgba(0,0,0,0.1);
            border-radius: 0 0 15px 15px;
            background: #f8f9fa;
        }
        
        /* Client Display Enhancements */
        .client-display {
            max-width: 300px;
        }
        
        .client-expandable {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .client-expandable:hover {
            background: rgba(102, 126, 234, 0.1);
            border-radius: 8px;
            padding: 0.5rem;
        }
        
        /* Bulk Assessment Table Specific */
        .bulk-assessment-row {
            position: relative;
        }
        
        .bulk-assessment-row::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            border-radius: 0 4px 4px 0;
        }
        
        /* Loading States */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive Design for Bulk Assessment */
        @media (max-width: 768px) {
            .bulk-actions {
                flex-direction: column;
            }
            
            .client-display {
                max-width: 100%;
            }
            
            .btn-xs {
                padding: 0.2rem 0.4rem;
                font-size: 0.65rem;
            }
        }
        
        /* PDF styles removed as they are no longer needed */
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
                            <a class="nav-link" href="add_assessment.php">
                                <span class="material-icons me-1">add</span> Add Assessment
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link active" href="myassessment.php">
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
                    <div>
                        <h1>My IT Assessments</h1>
                        <p class="text-muted mb-0">Grouped by client name. Shows consolidated view of all assessments per client.</p>
                    </div>
                    <a href="add_assessment.php" class="btn btn-primary">
                        <span class="material-icons">add</span> New Assessment
                    </a>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover w-100" id="assessmentsTable">
                                <thead>
                                    <tr>
                                        <th>Latest Date</th>
                                        <th>Client Name</th>
                                        <th>Office</th>
                                        <th>Location</th>
                                        <th>Total Equipment</th>
                                        <th>Assessment Count</th>
                                        <th>Equipment Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded via JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <!-- Assessment View Modal -->
<div class="modal fade" id="viewAssessmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 px-4 py-3" style="background: linear-gradient(135deg, #ef6c00, #ffa726); color: white;">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <span class="material-icons align-middle me-2">assessment</span>
                        Assessment Details
                    </h5>
                    <small class="text-white-50" id="modalAssessmentDate"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-4">
                <!-- Assessment Overview -->
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-1">Client's Name</h6>
                                <p class="mb-0 fw-medium" id="modalClientName"></p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-1">Office</h6>
                                <p class="mb-0 fw-medium" id="modalOffice"></p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-1">Location</h6>
                                <p class="mb-0 fw-medium" id="modalLocation"></p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-1">Assessment Type</h6>
                                <p class="mb-0 fw-medium" id="modalAssessmentType"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Equipment Details Section -->
                <div class="row g-4" id="equipmentDetailsContainer">
                    <!-- Equipment cards will be dynamically loaded here -->
                </div>

                <!-- Uploaded Files -->
                <div class="mt-4">
                    <h6 class="fw-bold mb-3">
                        <span class="material-icons align-middle me-2">attach_file</span>
                        Uploaded Files
                    </h6>
                    <div id="modalUploadedFiles" class="rounded-3 bg-light p-3">
                        <!-- Files will be loaded here -->
                    </div>
                </div>

                <!-- Equipment Summary Table -->
                <div class="mt-4">
                    <h6 class="fw-bold mb-3">
                        <span class="material-icons align-middle me-2">list</span>
                        Equipment Summary
                    </h6>
                    <div class="table-responsive rounded-3 bg-light p-3">
                        <table class="table table-sm table-hover mb-0" id="modalEquipmentTable">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Unit Name</th>
                                    <th>Model</th>
                                    <th>Serial No.</th>
                                    <th>Property No.</th>
                                    <th>Status</th>
                                    <th>Assessment</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 px-4 pb-4">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printAssessment()">
                    <span class="material-icons">print</span> Print
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Equipment Detail View Modal -->
<div class="modal fade" id="equipmentDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    <span class="material-icons align-middle me-2">computer</span>
                    Equipment Details
                </h5>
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
                                        <div class="fw-bold" id="equipmentModalCategory"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Sub-Category</label>
                                        <div class="fw-bold" id="equipmentModalSubCategory"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Brand</label>
                                        <div class="fw-bold" id="equipmentModalBrand"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Model</label>
                                        <div class="fw-bold" id="equipmentModalModel"></div>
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
                                        <div class="fw-bold" id="equipmentModalPropertyNumber"></div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label text-muted">Serial Number</label>
                                        <div class="fw-bold" id="equipmentModalSerialNumber"></div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label text-muted">MAC Address</label>
                                        <div class="fw-bold" id="equipmentModalMacAddress"></div>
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
                                        <div class="fw-bold" id="equipmentModalProcessor"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Memory (RAM)</label>
                                        <div class="fw-bold" id="equipmentModalMemory"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Storage</label>
                                        <div class="fw-bold" id="equipmentModalStorage"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Operating System</label>
                                        <div class="fw-bold" id="equipmentModalOperatingSystem"></div>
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
                                        <div class="fw-bold" id="equipmentModalAssignedTo"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Position</label>
                                        <div class="fw-bold" id="equipmentModalPosition"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Office Name/Division</label>
                                        <div class="fw-bold" id="equipmentModalOfficeName"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Office Location</label>
                                        <div class="fw-bold" id="equipmentModalOfficeLocation"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Site</label>
                                        <div class="fw-bold" id="equipmentModalSite"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Domain</label>
                                        <div class="fw-bold" id="equipmentModalDomain"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status & Assessment -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><span class="material-icons align-middle me-1">health_and_safety</span> Status & Assessment</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label text-muted">Current Status</label>
                                        <div id="equipmentModalStatus"></div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label text-muted">Assessment Date</label>
                                        <div class="fw-bold" id="equipmentModalAssessmentDate"></div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label text-muted">Assessed By</label>
                                        <div class="fw-bold" id="equipmentModalAssessedBy"></div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label text-muted">Findings</label>
                                        <div class="fw-bold" id="equipmentModalFindings"></div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label text-muted">Remarks</label>
                                        <div class="fw-bold" id="equipmentModalRemarks"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Technical Details -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><span class="material-icons align-middle me-1">settings</span> Technical Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Hostname</label>
                                        <div class="fw-bold" id="equipmentModalHostname"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Administration Type</label>
                                        <div class="fw-bold" id="equipmentModalAdminType"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">With XDR</label>
                                        <div class="fw-bold" id="equipmentModalXDR"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Endpoint Security</label>
                                        <div class="fw-bold" id="equipmentModalEndpointSecurity"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Wireless MAC</label>
                                        <div class="fw-bold" id="equipmentModalWirelessMac"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Date Modified</label>
                                        <div class="fw-bold" id="equipmentModalDateModified"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-primary" onclick="editEquipmentDetails()">
                    <span class="material-icons me-1">edit</span> Edit Equipment
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Assessment Modal -->
<div class="modal fade" id="editAssessmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 px-4 py-3" style="background: linear-gradient(135deg, #ef6c00, #ffa726); color: white;">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <span class="material-icons align-middle me-2">edit</span>
                        Edit Assessment
                    </h5>
                    <small class="text-white-50">Update assessment details</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-4">
                <form id="editAssessmentForm">
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Client's Name</label>
                                    <input type="text" class="form-control" id="editClientName" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Assessment Date</label>
                                    <input type="date" class="form-control" id="editAssessmentDate" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Office</label>
                                    <input type="text" class="form-control" id="editOffice" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Location</label>
                                    <input type="text" class="form-control" id="editLocation" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Equipment List</h6>
                        <div class="table-responsive rounded-3 bg-light p-3">
                            <table class="table table-sm table-hover mb-0" id="editEquipmentTable">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Unit Name</th>
                                        <th>Model</th>
                                        <th>Serial No.</th>
                                        <th>Property No.</th>
                                        <th>Status</th>
                                        <th>Assessment</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <div class="mt-3">
                                <button type="button" class="btn btn-sm btn-dswd-outline" onclick="addEquipmentRow()">
                                    <span class="material-icons">add</span> Add Equipment
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Uploaded Files</h6>
                        <div id="editUploadedFiles" class="rounded-3 bg-light p-3">
                            <!-- Existing files preview -->
                            <div id="existingFiles" class="mb-3">
                                <!-- Files will be loaded here -->
                            </div>
                            
                            <!-- Upload new files -->
                            <div class="mb-3">
                                <label class="form-label text-muted">Upload PDF Document</label>
                                <input type="file" class="form-control" id="editPdfFile" accept=".pdf">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Upload Image</label>
                                <input type="file" class="form-control" id="editImageFile" accept="image/*">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top-0 px-4 pb-4">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveAssessment()">
                    <span class="material-icons">save</span> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
    
    <footer class="text-center text-muted py-3 small">
        &copy; <?php echo date('Y'); ?> DSWD FO5 ICTMS Productivity Enablement Team | Empowered by 
        <span class="empowerex-footer">EMPOWEREX</span>
    </footer>

    <!-- Assessment History Modal -->
    <div class="modal fade" id="assessmentHistoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <span class="material-icons align-middle me-2">history</span>
                        Assessment History
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <!-- Loading State -->
                    <div id="historyLoadingSpinner" class="text-center py-4">
                        <div class="spinner-border text-primary mb-2"></div>
                        <p class="text-muted small">Loading...</p>
                    </div>
                    
                    <!-- Main Content -->
                    <div id="historyContent" style="display: none;">
                        <!-- Equipment Info -->
                        <div class="alert alert-light border mb-3">
                            <div class="row small">
                                <div class="col-md-6">
                                    <strong id="historyEquipmentType"></strong><br>
                                    <span class="text-muted">Property:</span> <span id="historyPropertyNumber"></span><br>
                                    <span class="text-muted">Serial:</span> <span id="historySerialNumber"></span>
                                </div>
                                <div class="col-md-6">
                                    <span class="text-muted">Brand:</span> <span id="historyBrand"></span> <span id="historyModel"></span><br>
                                    <span class="text-muted">Location:</span> <span id="historySiteName"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline -->
                        <div id="assessmentTimeline"></div>
                    </div>
                    
                    <!-- Error State -->
                    <div id="historyError" class="text-center py-4" style="display: none;">
                        <span class="material-icons text-muted mb-2" style="font-size: 32px;">error_outline</span>
                        <h6 class="text-muted">Cannot Load History</h6>
                        <p class="text-muted small" id="historyErrorMessage"></p>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Client History Modal -->
    <div class="modal fade" id="clientHistoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 px-4 py-3" style="background: linear-gradient(135deg, #17a2b8, #20c997); color: white;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0">
                            <span class="material-icons align-middle me-2">person_search</span>
                            Client Assessment History
                        </h5>
                        <small class="text-white-50">All assessments for: <span id="clientHistoryName"></span></small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <!-- Loading Spinner -->
                    <div id="clientHistoryLoadingSpinner" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading client assessment history...</p>
                    </div>
                    
                    <!-- History Content -->
                    <div id="clientHistoryContent" style="display: none;">
                        <div id="clientAssessmentTimeline">
                            <!-- Timeline will be populated here -->
                        </div>
                    </div>
                    
                    <!-- Error State -->
                    <div id="clientHistoryError" class="alert alert-danger" style="display: none;">
                        <h6>Error Loading Client History</h6>
                        <p id="clientHistoryErrorMessage"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Track deleted files
        let deletedFiles = [];
        let currentAssessmentId = null;

        $(document).ready(function() {
            // Initialize the Bootstrap modal
            const viewModal = new bootstrap.Modal(document.getElementById('viewAssessmentModal'));
            window.viewModal = viewModal; // Make it globally accessible
            
            $('#assessmentsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '../api/v1/itassess_view.php',
                    data: function(d) {
                        d.user_id = <?php echo $userId; ?>;
                    }
                },
                columns: [
                    { 
                        data: 'assessment_date',
                        render: function(data) {
                            return data ? new Date(data).toLocaleDateString('en-PH') : 'N/A';
                        }
                    },
                    { 
                        data: 'client_name',
                        render: function(data, type, row) {
                            const totalClientAssessments = parseInt(row.total_client_assessments) || 0;
                            const equipmentCount = parseInt(row.equipment_count) || 0;
                            const assessmentDates = row.all_assessment_dates ? row.all_assessment_dates.split(',') : [];
                            const assessmentTypes = row.all_assessment_types ? row.all_assessment_types.split(',') : [];
                            
                            // For grouped client view, always show the client with their assessment history
                            let clientDisplay = `<div class="fw-bold">
                                <i class="material-icons" style="font-size: 16px;">person</i> ${data || 'N/A'}</div>`;
                            
                            if (totalClientAssessments > 1 && data && data.trim() !== '') {
                                clientDisplay = `<div class="fw-bold">
                                    <i class="material-icons" style="font-size: 16px;">person</i> ${data || 'N/A'}
                                    <br><small class="text-primary">
                                        <i class="material-icons" style="font-size: 12px;">history</i> 
                                        ${totalClientAssessments} assessments total
                                    </small>`;
                                
                                // Show latest assessment info
                                if (assessmentDates.length > 0) {
                                    const latestDate = new Date(assessmentDates[0]).toLocaleDateString('en-PH');
                                    const latestType = assessmentTypes[0] || 'Assessment';
                                    clientDisplay += `<br><small class="text-muted">
                                        Latest: ${latestType} (${latestDate})
                                    </small>`;
                                }
                                clientDisplay += '</div>';
                            } else if (totalClientAssessments === 1) {
                                clientDisplay = `<div class="fw-bold">
                                    <i class="material-icons" style="font-size: 16px;">person</i> ${data || 'N/A'}
                                    <br><small class="text-muted">
                                        Single assessment
                                    </small>
                                </div>`;
                            }
                            
                            return clientDisplay;
                        }
                    },
                    { data: 'office_name' },
                    { data: 'office_location' },
                    { 
                        data: 'equipment_count',
                        render: function(data, type, row) {
                            const equipmentCount = parseInt(data) || 0;
                            return `<span class="badge bg-secondary">
                                <i class="material-icons" style="font-size: 14px;">device_hub</i> 
                                ${equipmentCount} equipment
                            </span>`;
                        }
                    },
                    { 
                        data: 'total_client_assessments',
                        render: function(data, type, row) {
                            const totalAssessments = parseInt(data) || 0;
                            if (totalAssessments > 1) {
                                return `<span class="badge bg-info text-dark">
                                    <i class="material-icons" style="font-size: 14px;">history</i> 
                                    ${totalAssessments} assessments
                                </span>`;
                            } else {
                                return `<span class="badge bg-primary">
                                    <i class="material-icons" style="font-size: 14px;">assessment</i> 
                                    1 assessment
                                </span>`;
                            }
                        }
                    },
                    { 
                        data: 'equipment_statuses',
                        render: function(data, type, row) {
                            if (!data) return 'N/A';
                            
                            const clientName = row.client_name || '';
                            const statuses = data.split(',').filter(status => status.trim());
                            
                            // Check if this is a "Multiple Clients" grouping or a single named client
                            if (clientName.includes('Multiple Clients')) {
                                // For "Multiple Clients" entries, show all unique statuses
                                const uniqueStatuses = [...new Set(statuses)];
                                return uniqueStatuses
                                    .map(status => {
                                        const cleanStatus = status.trim();
                                        const statusClass = cleanStatus.toLowerCase().replace(/\s+/g, '-');
                                        const displayStatus = cleanStatus.charAt(0).toUpperCase() + cleanStatus.slice(1).toLowerCase();
                                        return `<span class="status-badge status-${statusClass}">${displayStatus}</span>`;
                                    })
                                    .join(' ') || 'N/A';
                            } else {
                                // For single named clients (like "Jake Labrador"), show only the latest status
                                if (statuses.length > 0) {
                                    const latestStatus = statuses[0].trim();
                                    const statusClass = latestStatus.toLowerCase().replace(/\s+/g, '-');
                                    const displayStatus = latestStatus.charAt(0).toUpperCase() + latestStatus.slice(1).toLowerCase();
                                    return `<span class="status-badge status-${statusClass}">${displayStatus}</span>`;
                                }
                                return 'N/A';
                            }
                        }
                    },
                    {
                        data: 'id',
                        orderable: false,
                        render: function(data, type, row) {
                            const equipmentIds = row.equipment_ids || '';
                            const firstEquipmentId = equipmentIds.split(',')[0] || '';
                            const equipmentCount = parseInt(row.equipment_count) || 0;
                            const totalClientAssessments = parseInt(row.total_client_assessments) || 0;
                            const clientName = row.client_name || '';
                            const groupedAssessmentIds = row.grouped_assessment_ids || '';
                            
                            let actions = `
                                <div class="btn-group" role="group">`;
                            
                            // View button - if multiple assessments, show client history, otherwise show single assessment
                            if (totalClientAssessments > 1) {
                                actions += `
                                    <button class="btn btn-sm btn-dswd-outline" onclick="viewClientHistory('${encodeURIComponent(clientName)}')" title="View All Client Assessments">
                                        <span class="material-icons">folder_open</span>
                                    </button>`;
                            } else {
                                actions += `
                                    <button class="btn btn-sm btn-dswd-outline" onclick="viewAssessment(${data})" title="View Assessment">
                                        <span class="material-icons">visibility</span>
                                    </button>`;
                            }
                            
                            // Edit latest assessment button
                            actions += `
                                <button class="btn btn-sm btn-dswd-outline" onclick="editAssessment(${data})" title="Edit Latest Assessment">
                                    <span class="material-icons">edit</span>
                                </button>`;
                            
                            // Equipment history button
                            if (firstEquipmentId) {
                                actions += `
                                    <button class="btn btn-sm btn-dswd-outline" onclick="viewAssessmentHistory('${firstEquipmentId}')" title="Equipment History">
                                        <span class="material-icons">devices</span>
                                    </button>`;
                            }
                            
                            // Bulk assessment management button - show if multiple equipment or multiple clients
                            if (equipmentCount > 1 || totalClientAssessments > 1) {
                                actions += `
                                    <button class="btn btn-sm btn-info" onclick="manageBulkClients(${data})" title="Manage Clients">
                                        <span class="material-icons">groups</span>
                                    </button>`;
                            }
                            
                            // Print button
                            actions += `
                                <button class="btn btn-sm btn-dswd-outline" onclick="printAssessment(${data})" title="Print Assessment">
                                    <span class="material-icons">print</span>
                                </button>`;
                            
                            actions += `
                                    <button class="btn btn-sm btn-dswd-outline" onclick="deleteAssessment(${data})" title="Delete Latest Assessment">
                                        <span class="material-icons">delete</span>
                                    </button>
                                </div>
                            `;
                            
                            return actions;
                        }
                    }
                ],
                order: [[0, 'desc']],
                scrollX: true,
                autoWidth: false,
                columnDefs: [
                    { width: "12%", targets: 0 }, // Latest Date
                    { width: "20%", targets: 1 }, // Client Name
                    { width: "15%", targets: 2 }, // Office
                    { width: "15%", targets: 3 }, // Location  
                    { width: "12%", targets: 4 }, // Total Equipment
                    { width: "12%", targets: 5 }, // Assessment Count
                    { width: "14%", targets: 6 }, // Equipment Status
                    { width: "20%", targets: 7 }  // Actions
                ]
            });
        });

        function viewAssessment(id) {
            if (!id) return;
            
            fetch(`../api/v1/itassess_view.php?id=${encodeURIComponent(id)}&user_id=<?php echo $userId; ?>`)
                .then(response => response.json())
                .then(response => {
                    if (!response.success || !response.data) {
                        throw new Error('Failed to load assessment data');
                    }

                    const assessment = response.data;
                    console.log('Assessment Data:', assessment); // Debug line to check data structure
                    
                    // Set modal content
                    $('#modalClientName').text(assessment.client_name || 'N/A');
                    $('#modalAssessmentDate').text(
                        assessment.assessment_date ? 
                        new Date(assessment.assessment_date).toLocaleDateString('en-PH') : 
                        'N/A'
                    );
                    $('#modalOffice').text(assessment.office_name || 'N/A');
                    $('#modalLocation').text(assessment.office_location || 'N/A');
                    
                    // Set assessment type
                    const equipmentCount = assessment.equipment_details ? assessment.equipment_details.length : 0;
                    const assessmentType = equipmentCount > 1 ? 'Bulk' : 'Single';
                    const typeIcon = equipmentCount > 1 ? 'layers' : 'person';
                    const typeClass = equipmentCount > 1 ? 'primary' : 'secondary';
                    $('#modalAssessmentType').html(`
                        <span class="badge bg-${typeClass}">
                            <span class="material-icons" style="font-size: 14px; vertical-align: middle;">${typeIcon}</span>
                            ${assessmentType}${equipmentCount > 1 ? ` (${equipmentCount})` : ''}
                        </span>
                    `);
                    
                    // Load uploaded files
                    const filesContainer = $('#modalUploadedFiles');
                    filesContainer.empty();
                    
                    let hasFiles = false;
                    
                    // Look for files in assessment data
                    let pdfPath = assessment.pdf_path || assessment.dtr_path || null;
                    let imagePath = assessment.image_path || assessment.img_path || null;
                    
                    // If not found at root level, look in equipment details
                    if ((!pdfPath || !imagePath) && assessment.equipment_details && assessment.equipment_details.length > 0) {
                        assessment.equipment_details.forEach(eq => {
                            if (!pdfPath && (eq.pdf_path || eq.dtr_path)) {
                                pdfPath = eq.pdf_path || eq.dtr_path;
                            }
                            if (!imagePath && (eq.image_path || eq.img_path)) {
                                imagePath = eq.image_path || eq.img_path;
                            }
                        });
                    }
                    
                    console.log('File paths found:', { pdfPath, imagePath });
                    
                    // Handle PDF file if exists
                    if (pdfPath) {
                        hasFiles = true;
                        const pdfFileName = pdfPath.includes('/') ? pdfPath.split('/').pop() : pdfPath;
                        const filePath = pdfPath.startsWith('/') ? pdfPath : `../uploads/itassess/${pdfFileName}`;
                        const fileItem = $(`
                            <div class="file-item d-flex align-items-start">
                                <div class="d-flex align-items-center w-100">
                                    <span class="material-icons me-3" style="font-size: 32px; color: #ef6c00;">picture_as_pdf</span>
                                    <div class="flex-grow-1">
                                        <div class="file-name">${pdfFileName}</div>
                                        <div class="mt-2">
                                            <a href="${filePath}" 
                                               class="btn btn-sm btn-dswd-outline me-2" 
                                               target="_blank">
                                                <span class="material-icons">open_in_new</span> Open
                                            </a>
                                            <a href="${filePath}" 
                                               class="btn btn-sm btn-dswd-outline"
                                               download>
                                                <span class="material-icons">download</span> Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `);
                        filesContainer.append(fileItem);
                    }
                    
                    // Handle Image file if exists
                    // Note: imagePath is now set from equipment_details above
                    console.log('Image Path:', imagePath); // Debug log
                    if (imagePath) {
                        hasFiles = true;
                        const imageFileName = imagePath.includes('/') ? imagePath.split('/').pop() : imagePath;
                        const filePath = imagePath.startsWith('/') ? imagePath : `../uploads/itassess/${imageFileName}`;
                        const fileItem = $(`
                            <div class="file-item d-flex align-items-start">
                                <div class="file-preview-container me-3">
                                    <img src="${filePath}" 
                                         class="img-preview"
                                         alt="${imageFileName}">
                                </div>
                                <div class="flex-grow-1">
                                    <div class="file-name">${imageFileName}</div>
                                    <div class="mt-2">
                                        <a href="${filePath}" 
                                           class="btn btn-sm btn-dswd-outline me-2" 
                                           target="_blank">
                                            <span class="material-icons">open_in_new</span> Open
                                        </a>
                                        <a href="${filePath}" 
                                           class="btn btn-sm btn-dswd-outline"
                                           download>
                                            <span class="material-icons">download</span> Download
                                        </a>
                                    </div>
                                    <div class="mt-2">
                                        <img src="${filePath}" 
                                             class="file-preview" 
                                             alt="${imageFileName}">
                                    </div>
                                </div>
                            </div>
                        `);
                        filesContainer.append(fileItem);
                    }
                    
                    if (!hasFiles) {
                        filesContainer.append(`
                            <div class="text-muted">No files uploaded</div>
                        `);
                    }
                    
                    // Load equipment details with enhanced cards
                    loadEquipmentDetailsCards(assessment.equipment_details || []);
                    
                    // Load equipment summary table
                    const tbody = $('#modalEquipmentTable tbody');
                    tbody.empty();
                    
                    if (assessment.equipment_details && assessment.equipment_details.length > 0) {
                        assessment.equipment_details.forEach((eq, index) => {
                            const attachments = [];
                            if (eq.image_path) {
                                attachments.push(`<a href="../uploads/itassess/${eq.image_path}" target="_blank" class="btn btn-xs btn-outline-primary me-1"><i class="material-icons" style="font-size: 12px;">image</i></a>`);
                            }
                            if (eq.pdf_path) {
                                attachments.push(`<a href="../uploads/itassess/${eq.pdf_path}" target="_blank" class="btn btn-xs btn-outline-danger"><i class="material-icons" style="font-size: 12px;">picture_as_pdf</i></a>`);
                            }
                            const attachmentHtml = attachments.length > 0 ? attachments.join('') : '<small class="text-muted">None</small>';
                            
                            // Use comprehensive data with fallbacks
                            const category = eq.category || eq.equipment_type || 'N/A';
                            const unitName = eq.unit_name || eq.computer_hostname || eq.hostname || 'N/A';
                            const model = eq.model || 'N/A';
                            const serialNumber = eq.serial_number || 'N/A';
                            const propertyNumber = eq.property_number || 'N/A';
                            const status = eq.status || eq.inventory_status || 'unknown';
                            const assessment = eq.assessment || eq.inventory_findings || 'N/A';
                            
                            const statusClass = status.toLowerCase().replace(/\s+/g, '-');
                            const statusText = status.charAt(0).toUpperCase() + status.slice(1).toLowerCase();
                            
                            tbody.append(`
                                <tr>
                                    <td>${category}</td>
                                    <td>${unitName}</td>
                                    <td>${model}</td>
                                    <td>${serialNumber}</td>
                                    <td>${propertyNumber}</td>
                                    <td>
                                        <span class="status-badge status-${statusClass}">
                                            ${statusText}
                                        </span>
                                    </td>
                                    <td>${assessment}</td>
                                    <td>
                                        <button class="btn btn-xs btn-outline-info me-1" onclick="viewEquipmentDetails(${index})" title="View Details">
                                            <i class="material-icons" style="font-size: 12px;">visibility</i>
                                        </button>
                                        ${attachmentHtml}
                                    </td>
                                </tr>
                            `);
                        });
                    } else {
                        tbody.append(`
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No equipment details available
                                </td>
                            </tr>
                        `);
                    }
                    
                    // Show modal using Bootstrap 5
                    window.viewModal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load assessment details: ' + error.message);
                });
        }

        function editAssessment(id) {
            if (!id) return;
            
            // Initialize the edit modal
            const editModal = new bootstrap.Modal(document.getElementById('editAssessmentModal'));
            
            // Store the current assessment ID
            currentAssessmentId = id;
            // Reset deleted files array
            deletedFiles = [];
            
            // Fetch the assessment data (reusing the view endpoint for now)
            fetch(`../api/v1/itassess_view.php?id=${encodeURIComponent(id)}&user_id=<?php echo $userId; ?>`)
                .then(response => response.json())
                .then(response => {
                    if (!response.success || !response.data) {
                        throw new Error('Failed to load assessment data');
                    }

                    const assessment = response.data;
                    
                    // Populate the form fields
                    document.getElementById('editClientName').value = assessment.client_name || '';
                    document.getElementById('editAssessmentDate').value = assessment.assessment_date ? 
                        new Date(assessment.assessment_date).toISOString().split('T')[0] : '';
                    document.getElementById('editOffice').value = assessment.office_name || '';
                    document.getElementById('editLocation').value = assessment.office_location || '';
                    
                    // Load existing files
                    const existingFilesContainer = $('#existingFiles');
                    existingFilesContainer.empty();
                    
                    let hasFiles = false;
                    
                    // Look for files in assessment data
                    let pdfPath = assessment.pdf_path || assessment.dtr_path || null;
                    let imagePath = assessment.image_path || assessment.img_path || null;
                    
                    // If not found at root level, look in equipment details
                    if ((!pdfPath || !imagePath) && assessment.equipment_details && assessment.equipment_details.length > 0) {
                        assessment.equipment_details.forEach(eq => {
                            if (!pdfPath && (eq.pdf_path || eq.dtr_path)) {
                                pdfPath = eq.pdf_path || eq.dtr_path;
                            }
                            if (!imagePath && (eq.image_path || eq.img_path)) {
                                imagePath = eq.image_path || eq.img_path;
                            }
                        });
                    }
                    
                    // Handle PDF file if exists
                    if (pdfPath) {
                        hasFiles = true;
                        const pdfFileName = pdfPath.includes('/') ? pdfPath.split('/').pop() : pdfPath;
                        const filePath = pdfPath.startsWith('/') ? pdfPath : `../uploads/itassess/${pdfFileName}`;
                        const fileItem = $(`
                            <div class="file-item d-flex align-items-start mb-3">
                                <div class="d-flex align-items-center w-100">
                                    <span class="material-icons me-3" style="font-size: 32px; color: #ef6c00;">picture_as_pdf</span>
                                    <div class="flex-grow-1">
                                        <div class="file-name">${pdfFileName}</div>
                                        <div class="mt-2">
                                            <a href="${filePath}" 
                                               class="btn btn-sm btn-dswd-outline me-2" 
                                               target="_blank">
                                                <span class="material-icons">open_in_new</span> Open
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="removeFile(this, 'pdf')">
                                                <span class="material-icons">delete</span> Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `);
                        existingFilesContainer.append(fileItem);
                    }
                    
                    // Handle Image file if exists
                    if (imagePath) {
                        hasFiles = true;
                        const imageFileName = imagePath.includes('/') ? imagePath.split('/').pop() : imagePath;
                        const filePath = imagePath.startsWith('/') ? imagePath : `../uploads/itassess/${imageFileName}`;
                        const fileItem = $(`
                            <div class="file-item d-flex align-items-start mb-3">
                                <div class="file-preview-container me-3">
                                    <img src="${filePath}" 
                                         class="img-preview"
                                         alt="${imageFileName}">
                                </div>
                                <div class="flex-grow-1">
                                    <div class="file-name">${imageFileName}</div>
                                    <div class="mt-2">
                                        <a href="${filePath}" 
                                           class="btn btn-sm btn-dswd-outline me-2" 
                                           target="_blank">
                                            <span class="material-icons">open_in_new</span> Open
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="removeFile(this, 'image')">
                                            <span class="material-icons">delete</span> Remove
                                        </button>
                                    </div>
                                    <div class="mt-2">
                                        <img src="${filePath}" 
                                             class="file-preview" 
                                             alt="${imageFileName}">
                                    </div>
                                </div>
                            </div>
                        `);
                        existingFilesContainer.append(fileItem);
                    }
                    
                    if (!hasFiles) {
                        existingFilesContainer.append(`
                            <div class="text-muted mb-3">No files currently uploaded</div>
                        `);
                    }
                    
                    // Populate equipment table
                    const tbody = document.getElementById('editEquipmentTable').getElementsByTagName('tbody')[0];
                    tbody.innerHTML = ''; // Clear existing rows
                    
                    if (assessment.equipment_details && assessment.equipment_details.length > 0) {
                        assessment.equipment_details.forEach((eq, index) => {
                            const row = tbody.insertRow();
                            row.innerHTML = renderEquipmentRow(eq);
                        });
                    }
                    
                    // Show the modal
                    editModal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load assessment details: ' + error.message);
                });
        }

        // Common categories for IT equipment
        const categoryOptions = [
            { value: '', label: 'Select Category' },
            { value: 'Desktop Computer', label: 'Desktop Computer' },
            { value: 'Laptop', label: 'Laptop' },
            { value: 'Printer', label: 'Printer' },
            { value: 'Scanner', label: 'Scanner' },
            { value: 'Network Equipment', label: 'Network Equipment' },
            { value: 'Server', label: 'Server' },
            { value: 'UPS', label: 'UPS' },
            { value: 'Monitor', label: 'Monitor' },
            { value: 'Projector', label: 'Projector' },
            { value: 'All-in-One PC', label: 'All-in-One PC' },
            { value: 'Thin Client', label: 'Thin Client' },
            { value: 'Workstation', label: 'Workstation' },
            { value: 'Kiosk', label: 'Kiosk' },
            { value: 'Keyboard', label: 'Keyboard' },
            { value: 'Mouse', label: 'Mouse' },
            { value: 'External Hard Drive', label: 'External Hard Drive' },
            { value: 'USB Flash Drive', label: 'USB Flash Drive' },
            { value: 'Webcam', label: 'Webcam' },
            { value: 'Microphone', label: 'Microphone' },
            { value: 'Speaker', label: 'Speaker' },
            { value: 'Headset', label: 'Headset' },
            { value: 'Router', label: 'Router' },
            { value: 'Switch', label: 'Switch' },
            { value: 'Access Point', label: 'Access Point' },
            { value: 'Other', label: 'Other' }
        ];

        // Render equipment row for edit modal
        function renderEquipmentRow(eq = {}) {
            return `
                <td>
                    <select class="form-select form-select-sm" required>
                        ${categoryOptions.map(opt => `<option value="${opt.value}" ${eq.category === opt.value ? 'selected' : ''}>${opt.label}</option>`).join('')}
                    </select>
                </td>
                <td><input type="text" class="form-control form-control-sm" value="${eq.unit_name || ''}" required></td>
                <td><input type="text" class="form-control form-control-sm" value="${eq.model || ''}"></td>
                <td><input type="text" class="form-control form-control-sm" value="${eq.serial_number || ''}"></td>
                <td><input type="text" class="form-control form-control-sm" value="${eq.property_number || ''}"></td>
                <td>
                    <select class="form-select form-select-sm">
                        <option value="SERVICEABLE" ${eq.status === 'SERVICEABLE' ? 'selected' : ''}>Serviceable</option>
                        <option value="UNSERVICEABLE" ${eq.status === 'UNSERVICEABLE' ? 'selected' : ''}>Unserviceable</option>
                    </select>
                </td>
                <td><textarea class="form-control form-control-sm" rows="5" required>${eq.assessment || ''}</textarea></td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeEquipmentRow(this)">
                        <span class="material-icons">remove</span>
                    </button>
                </td>
            `;
        }

        // Add equipment row in edit modal
        function addEquipmentRow() {
            const tbody = document.getElementById('editEquipmentTable').getElementsByTagName('tbody')[0];
            const row = tbody.insertRow();
            row.innerHTML = renderEquipmentRow();
        }

        function removeEquipmentRow(button) {
            const row = button.closest('tr');
            row.remove();
        }

        function removeFile(button, type) {
            const fileItem = $(button).closest('.file-item');
            const fileName = fileItem.find('.file-name').text();
            
            if (confirm(`Are you sure you want to remove ${fileName}?`)) {
                // Add to deleted files array
                deletedFiles.push({
                    name: fileName,
                    type: type
                });
                
                fileItem.fadeOut(300, function() {
                    $(this).remove();
                    // Show "No files" message if this was the last file
                    const container = $('#existingFiles');
                    if (container.children().length === 0) {
                        container.append(`
                            <div class="text-muted mb-3">No files currently uploaded</div>
                        `);
                    }
                });
                
                // Clear the corresponding file input
                if (type === 'pdf') {
                    $('#editPdfFile').val('');
                } else if (type === 'image') {
                    $('#editImageFile').val('');
                }
            }
        }

        function saveAssessment() {
            if (!currentAssessmentId) {
                alert('Assessment ID not found');
                return;
            }

            // Create FormData object to handle file uploads
            const formData = new FormData();
            formData.append('id', currentAssessmentId);
            
            // Add basic assessment data
            formData.append('client_name', $('#editClientName').val());
            formData.append('assessment_date', $('#editAssessmentDate').val());
            formData.append('office_name', $('#editOffice').val());
            formData.append('office_location', $('#editLocation').val());
            
            // Add equipment details with validation
            const equipmentDetails = [];
            let equipmentValid = true;
            $('#editEquipmentTable tbody tr').each(function() {
                const row = $(this);
                const category = row.find('td:eq(0) select').val();
                const unit_name = row.find('td:eq(1) input').val();
                const assessment = row.find('td:eq(6) input').val();
                // Highlight missing required fields
                row.find('td:eq(0) select').toggleClass('is-invalid', !category);
                row.find('td:eq(1) input').toggleClass('is-invalid', !unit_name);
                row.find('td:eq(6) input').toggleClass('is-invalid', !assessment);
                if (!category || !unit_name || !assessment) equipmentValid = false;
                equipmentDetails.push({
                    category,
                    unit_name,
                    model: row.find('td:eq(2) input').val(),
                    serial_number: row.find('td:eq(3) input').val(),
                    property_number: row.find('td:eq(4) input').val(),
                    status: row.find('td:eq(5) select').val(),
                    assessment
                });
            });
            if (!equipmentValid) {
                alert('Please fill in all required equipment fields.');
                saveBtn.html(originalText);
                saveBtn.prop('disabled', false);
                return;
            }
            formData.append('equipment_details', JSON.stringify(equipmentDetails));
            
            // Add deleted files information
            formData.append('deleted_files', JSON.stringify(deletedFiles));
            
            // Add new files if selected
            const pdfFile = $('#editPdfFile')[0].files[0];
            const imageFile = $('#editImageFile')[0].files[0];
            
            if (pdfFile) {
                formData.append('pdf_file', pdfFile);
            }
            if (imageFile) {
                formData.append('image_file', imageFile);
            }

            // Show loading state
            const saveBtn = $('#editAssessmentModal .modal-footer .btn-dswd');
            const originalText = saveBtn.html();
            saveBtn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
            saveBtn.prop('disabled', true);
            
            // Send to backend
            fetch('../api/v1/itassess_update.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Assessment updated successfully');
                    $('#editAssessmentModal').modal('hide');
                    // Refresh the DataTable
                    $('#assessmentsTable').DataTable().ajax.reload();
                } else {
                    throw new Error(data.error || 'Failed to update assessment');
                }
            })
            .catch(error => {
                console.error('Save Error:', error);
                alert(error.message);
            })
            .finally(() => {
                // Reset button state
                saveBtn.html(originalText);
                saveBtn.prop('disabled', false);
            });
        }

        function viewAssessmentHistory(equipmentId) {
            if (!equipmentId) {
                alert('No equipment ID available for history.');
                return;
            }

            // Show the modal and loading state
            const historyModal = new bootstrap.Modal(document.getElementById('assessmentHistoryModal'));
            historyModal.show();
            
            // Reset modal content
            $('#historyContent').hide();
            $('#historyError').hide();
            $('#historyLoadingSpinner').show();

            // Fetch assessment history
            fetch('../api/v1/assessment_history.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `equipment_id=${encodeURIComponent(equipmentId)}`
            })
            .then(response => {
                console.log('History API Response Status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('History API Response Data:', data);
                $('#historyLoadingSpinner').hide();
                
                if (data.success) {
                    // Populate equipment information
                    $('#historyEquipmentType').text(data.equipment.equipment_type || 'N/A');
                    $('#historyPropertyNumber').text(data.equipment.property_number || 'N/A');
                    $('#historySerialNumber').text(data.equipment.serial_number || 'N/A');
                    $('#historyBrand').text(data.equipment.brand || 'N/A');
                    $('#historyModel').text(data.equipment.model || 'N/A');
                    $('#historySiteName').text(data.equipment.site_name || 'N/A');

                    // Create assessment timeline
                    let timelineHtml = '';
                    if (data.data && data.data.assessments && data.data.assessments.length > 0) {
                        timelineHtml = '<div class="timeline">';
                        
                        // Determine which item should be marked as "Latest"
                        // If inventory is newer than the last assessment, show that info
                        // Otherwise, mark the first assessment as latest
                        const showInventoryAsLatest = data.data.inventory_is_newer;
                        const inventoryStatus = data.data.inventory_status;
                        const inventoryModified = data.data.inventory_modified;
                        
                        // Add inventory status as latest if it's newer
                        if (showInventoryAsLatest && inventoryStatus) {
                            const inventoryDate = inventoryModified ? new Date(inventoryModified).toLocaleDateString('en-PH') : 'Unknown Date';
                            timelineHtml += `
                                <div class="timeline-item">
                                    <div class="timeline-marker latest"></div>
                                    <div class="timeline-content">
                                        <div class="timeline-card latest">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="text-success mb-0">Current Status</h6>
                                                <span class="timeline-date">${inventoryDate}</span>
                                            </div>
                                            <div class="compact-info">
                                                <span class="status-badge bg-success text-white">${inventoryStatus}</span>
                                                <span class="text-muted ms-2">• From inventory system</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }
                        
                        data.data.assessments.forEach((assessment, index) => {
                            const assessmentDate = new Date(assessment.assessment_date).toLocaleDateString('en-PH');
                            const isLatest = !showInventoryAsLatest && index === 0;
                            
                            // Determine status badge color
                            const statusColor = assessment.assessment_status ? 
                                (assessment.assessment_status.toLowerCase().includes('serviceable') ? 'success' :
                                 assessment.assessment_status.toLowerCase().includes('unserviceable') ? 'danger' :
                                 assessment.assessment_status.toLowerCase().includes('repair') ? 'warning' : 'secondary') : 'secondary';
                            
                            timelineHtml += `
                                <div class="timeline-item">
                                    <div class="timeline-marker ${isLatest ? 'latest' : ''}"></div>
                                    <div class="timeline-content">
                                        <div class="timeline-card ${isLatest ? 'latest' : ''}">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="mb-0">${assessment.assessment_type || 'Assessment'}</h6>
                                                <span class="timeline-date">${assessmentDate}</span>
                                            </div>
                                            <div class="compact-info mb-2">
                                                <span class="status-badge bg-${statusColor} text-white">${assessment.assessment_status || 'N/A'}</span>
                                                ${assessment.estimated_cost ? `<span class="text-primary ms-2 fw-bold">₱${parseFloat(assessment.estimated_cost).toLocaleString()}</span>` : ''}
                                            </div>
                                            <div class="compact-info text-muted">
                                                <div><strong>Client:</strong> ${assessment.client_name || 'N/A'}</div>
                                                <div><strong>Assessor:</strong> ${assessment.assessor_name || 'N/A'}</div>
                                            </div>
                                            ${assessment.assessment_findings ? `
                                            <div class="compact-info mt-2">
                                                <small class="text-muted">Findings:</small>
                                                <div class="text-dark small">${assessment.assessment_findings}</div>
                                            </div>` : ''}
                                            ${assessment.recommendations ? `
                                            <div class="compact-info mt-2">
                                                <small class="text-muted">Recommendations:</small>
                                                <div class="text-warning small">${assessment.recommendations}</div>
                                            </div>` : ''}
                                            ${(assessment.image_path || assessment.pdf_path) ? `
                                            <div class="mt-2">
                                                ${assessment.image_path ? `<a href="../uploads/itassess/${assessment.image_path}" target="_blank" class="btn btn-outline-primary btn-sm me-1">Image</a>` : ''}
                                                ${assessment.pdf_path ? `<a href="../uploads/itassess/${assessment.pdf_path}" target="_blank" class="btn btn-outline-danger btn-sm">PDF</a>` : ''}
                                            </div>` : ''}
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        timelineHtml += '</div>';
                    } else if (data.data && data.data.inventory_status) {
                        // Show inventory status only
                        const inventoryDate = data.data.inventory_modified ? new Date(data.data.inventory_modified).toLocaleDateString('en-PH') : 'Unknown Date';
                        timelineHtml = `
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-marker"></div>
                                    <div class="timeline-content">
                                        <div class="timeline-card">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="mb-0">Inventory Status</h6>
                                                <span class="timeline-date">${inventoryDate}</span>
                                            </div>
                                            <div class="compact-info">
                                                <span class="status-badge bg-info text-white">${data.data.inventory_status}</span>
                                                <span class="text-muted ms-2">• No assessments yet</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        timelineHtml = `
                            <div class="text-center py-3">
                                <span class="material-icons text-muted mb-2" style="font-size: 32px;">history_toggle_off</span>
                                <h6 class="text-muted">No History Available</h6>
                                <p class="text-muted small mb-0">No assessments have been conducted for this equipment.</p>
                            </div>
                        `;
                    }

                    $('#assessmentTimeline').html(timelineHtml);
                    $('#historyContent').show();
                } else {
                    console.log('History API Error:', data.message, data);
                    $('#historyErrorMessage').text(data.message || 'Failed to load assessment history');
                    $('#historyError').show();
                }
            })
            .catch(error => {
                console.error('Error fetching assessment history:', error);
                $('#historyLoadingSpinner').hide();
                $('#historyErrorMessage').text('An error occurred while loading assessment history');
                $('#historyError').show();
            });
        }

        function viewClientHistory(clientName) {
            if (!clientName) {
                alert('No client name available for history.');
                return;
            }

            // Show the modal and loading state
            const clientHistoryModal = new bootstrap.Modal(document.getElementById('clientHistoryModal'));
            clientHistoryModal.show();
            
            // Reset modal content
            $('#clientHistoryContent').hide();
            $('#clientHistoryError').hide();
            $('#clientHistoryLoadingSpinner').show();
            $('#clientHistoryName').text(decodeURIComponent(clientName));

            // Fetch client assessment history
            fetch('../api/v1/client_history.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `client_name=${encodeURIComponent(clientName)}&user_id=<?php echo $userId; ?>`
            })
            .then(response => response.json())
            .then(data => {
                $('#clientHistoryLoadingSpinner').hide();
                
                if (data.success) {
                    // Create assessment timeline for client
                    let timelineHtml = '';
                    if (data.assessments && data.assessments.length > 0) {
                        timelineHtml = '<div class="timeline">';
                        data.assessments.forEach((assessment, index) => {
                            const assessmentDate = new Date(assessment.assessment_date).toLocaleDateString('en-PH');
                            const isLatest = index === 0;
                            const equipmentCount = parseInt(assessment.equipment_count) || 0;
                            
                            timelineHtml += `
                                <div class="timeline-item ${isLatest ? 'latest' : ''}">
                                    <div class="timeline-marker ${isLatest ? 'bg-success' : 'bg-secondary'}">
                                        ${index + 1}
                                    </div>
                                    <div class="timeline-content">
                                        <div class="card ${isLatest ? 'border-success' : ''}">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0">
                                                    ${assessment.assessment_type || 'Assessment'} 
                                                    ${isLatest ? '<span class="badge bg-success ms-2">Latest</span>' : ''}
                                                    <span class="badge bg-info ms-2">${equipmentCount} Equipment${equipmentCount > 1 ? 's' : ''}</span>
                                                </h6>
                                                <small class="text-muted">${assessmentDate}</small>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <small><strong>Office:</strong> ${assessment.office_name || 'N/A'}</small><br>
                                                        <small><strong>Location:</strong> ${assessment.office_location || 'N/A'}</small><br>
                                                        <small><strong>Assessor:</strong> ${assessment.assessor_name || 'N/A'}</small><br>
                                                        <small><strong>Assessment ID:</strong> #${assessment.id}</small>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small><strong>Equipment Status:</strong><br>
                                                        ${assessment.equipment_statuses ? 
                                                            assessment.equipment_statuses.split(',')
                                                                .filter(status => status.trim())
                                                                .map(status => {
                                                                    const cleanStatus = status.trim();
                                                                    const statusClass = cleanStatus.toLowerCase().replace(/\\s+/g, '-');
                                                                    return `<span class="status-badge status-${statusClass}">${cleanStatus}</span>`;
                                                                })
                                                                .join(' ') 
                                                            : 'N/A'
                                                        }</small>
                                                    </div>
                                                </div>
                                                <div class="mt-2">
                                                    <button class="btn btn-sm btn-outline-primary" onclick="viewAssessment(${assessment.id})">
                                                        <i class="material-icons me-1" style="font-size: 14px;">visibility</i>View Details
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-secondary" onclick="editAssessment(${assessment.id})">
                                                        <i class="material-icons me-1" style="font-size: 14px;">edit</i>Edit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        timelineHtml += '</div>';
                    } else {
                        timelineHtml = '<div class="alert alert-info">No assessment history found for this client.</div>';
                    }

                    $('#clientAssessmentTimeline').html(timelineHtml);
                    $('#clientHistoryContent').show();
                } else {
                    $('#clientHistoryErrorMessage').text(data.message || 'Failed to load client assessment history');
                    $('#clientHistoryError').show();
                }
            })
            .catch(error => {
                console.error('Error fetching client assessment history:', error);
                $('#clientHistoryLoadingSpinner').hide();
                $('#clientHistoryErrorMessage').text('An error occurred while loading client assessment history');
                $('#clientHistoryError').show();
            });
        }

        function deleteAssessment(id) {
            if (!id || !confirm('Are you sure you want to delete this assessment?')) return;
            
            fetch(`../api/v1/itassess_delete.php?id=${encodeURIComponent(id)}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    $('#assessmentsTable').DataTable().ajax.reload();
                    alert('Assessment deleted successfully');
                } else {
                    throw new Error(data.error || 'Failed to delete assessment');
                }
            })
            .catch(error => {
                console.error('Delete Error:', error);
                alert(error.message);
            });
        }

        function printAssessment(id) {
            if (!id) {
                alert('No assessment ID provided for printing.');
                return;
            }
            
            // Open the print page in a new tab/window with auto-print enabled
            const printUrl = `print_assessment.php?id=${encodeURIComponent(id)}&auto_print=true`;
            window.open(printUrl, '_blank');
        }
            
            // Function to generate the printable report
            function generatePrintableReport() {
                // Get the assessment details from the modal
                const clientName = $('#modalClientName').text();
                const assessmentDate = $('#modalAssessmentDate').text();
                const office = $('#modalOffice').text();
                const location = $('#modalLocation').text();
            
            // Get the current date for formatting
            const today = new Date();
            const month = today.toLocaleString('en-US', { month: 'long' });
            const day = today.getDate();
            const year = today.getFullYear();
            const dayWithSuffix = day + (day % 10 == 1 && day != 11 ? 'st' : day % 10 == 2 && day != 12 ? 'nd' : day % 10 == 3 && day != 13 ? 'rd' : 'th');
            
            // Get user information from session (for assessor name and position)
            const assessorName = '<?php echo isset($_SESSION["user"]["employee"]["full_name"]) ? $_SESSION["user"]["employee"]["full_name"] : "DSWD FO5 ICT Staff"; ?>';
            const assessorPosition = '<?php echo isset($_SESSION["user"]["employee"]["position"]["name"]) ? $_SESSION["user"]["employee"]["position"]["name"] : ""; ?>';
            
            // Get the equipment details
            const equipmentDetails = [];
            $('#modalEquipmentTable tbody tr').each(function() {
                const row = $(this);
                const equipment = {
                    category: row.find('td:eq(0)').text().trim(),
                    unitName: row.find('td:eq(1)').text().trim(),
                    model: row.find('td:eq(2)').text().trim(),
                    serialNumber: row.find('td:eq(3)').text().trim(),
                    propertyNumber: row.find('td:eq(4)').text().trim(),
                    status: row.find('td:eq(5)').text().trim(),
                    assessment: row.find('td:eq(6)').text().trim()
                };
                equipmentDetails.push(equipment);
            });
            
            // Open the print window
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>IT Assessment Report</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        @page {
                            size: A4;
                            margin: 1cm;
                        }
                        body { 
                            font-family: Arial, sans-serif;
                            font-size: 12pt;
                            margin: 0;
                            padding: 20px;
                        }
                        .report-header {
                            text-align: center;
                            margin-bottom: 30px;
                        }
                        .logo {
                            max-width: 120px;
                            height: auto;
                            margin-bottom: 15px;
                            display: block;
                            margin-left: auto;
                            margin-right: auto;
                            object-fit: contain;
                            /* Ensure visibility */
                            visibility: visible !important;
                            opacity: 1 !important;
                        }
                        .report-title {
                            font-size: 16pt;
                            font-weight: bold;
                            margin: 20px 0;
                        }
                        .assessment-statement {
                            margin: 30px 0;
                            font-size: 12pt;
                            line-height: 1.5;
                        }
                        .table {
                            width: 100%;
                            margin-bottom: 30px;
                            border-collapse: collapse;
                        }
                        .table th, .table td {
                            border: 1px solid #333;
                            padding: 8px 12px;
                            vertical-align: top;
                        }
                        .table thead th {
                            background-color: #f5f5f5;
                            font-weight: bold;
                            text-align: center;
                        }
                        .signature-section {
                            margin-top: 50px;
                            display: flex;
                            flex-direction: column;
                        }
                        .signature-line {
                            border-top: 1px solid #333;
                            width: 200px;
                            margin-top: 50px;
                        }
                    </style>
                </head>
                <body>
                    <div class="report-header">
                        <!-- Preloaded logo -->
                        <img src="${logoPreloader.src}" 
                             alt="DSWD Logo" class="logo" 
                             style="visibility: visible !important; display: block !important;">
                        <div style="font-size: 11pt;">Republic of the Philippines</div>
                        <div style="font-size: 14pt; font-weight: bold;">DEPARTMENT OF SOCIAL WELFARE AND DEVELOPMENT</div>
                        <div style="font-size: 12pt;">Field Office No. V</div>
                        <div style="font-size: 11pt;">Embarcadero de Legazpi, Legazpi City</div>
                        
                        <div class="report-title">IT ASSESSMENT REPORT</div>
                    </div>
                    
                    <div class="assessment-statement">
                        The undersigned assessed ICT Equipment from <strong>${clientName}</strong> on the ${dayWithSuffix} day of ${month} ${year}.
                    </div>
                    
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 60%;">EQUIPMENT DETAILS</th>
                                <th style="width: 40%;">ASSESSMENT</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${equipmentDetails.map(equipment => `
                                <tr>
                                    <td>
                                        <strong>Unit:</strong> ${equipment.unitName}<br>
                                        <strong>Model:</strong> ${equipment.model}<br>
                                        <strong>SN:</strong> ${equipment.serialNumber}<br>
                                        <strong>PN:</strong> ${equipment.propertyNumber}
                                    </td>
                                    <td>
                                        <ul style="padding-left: 20px; margin: 0;">
                                            <li>${equipment.status.charAt(0).toUpperCase() + equipment.status.slice(1).toLowerCase()};</li>
                                            <li>${equipment.assessment}</li>
                                        </ul>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                    
                    <div>
                        Assessed and prepared by:
                        <div class="signature-section">
                            <div class="signature-line"></div>
                            <div style="font-weight: bold;">${assessorName}</div>
                            <div style="font-style: italic;">${assessorPosition}</div>
                        </div>
                        
                        <div class="signature-section" style="margin-top: 30px;">
                            <div style="margin-bottom: 10px;">Received by:</div>
                            <div class="signature-line"></div>
                            <div style="font-weight: bold;">Client's Signature</div>
                            <div style="font-style: italic;">Date: _________________</div>
                        </div>
                        
                    </div>
                    
                    <div style="text-align: center; font-size: 10pt; color: #666; margin-top: 50px;">
                        RICTMS COPY
                    </div>
                    
                    <!-- Page break for second copy -->
                    <div style="page-break-before: always;">
                        <div class="report-header">
                            <!-- Preloaded logo -->
                            <img src="${logoPreloader.src}" 
                                 alt="DSWD Logo" class="logo"
                                 style="visibility: visible !important; display: block !important;">
                            <div style="font-size: 11pt;">Republic of the Philippines</div>
                            <div style="font-size: 14pt; font-weight: bold;">DEPARTMENT OF SOCIAL WELFARE AND DEVELOPMENT</div>
                            <div style="font-size: 12pt;">Field Office No. V</div>
                            <div style="font-size: 11pt;">Embarcadero de Legazpi, Legazpi City</div>
                            
                            <div class="report-title">IT ASSESSMENT REPORT</div>
                        </div>
                        
                        <div class="assessment-statement">
                            The undersigned assessed ICT Equipment from <strong>${clientName}</strong> on the ${dayWithSuffix} day of ${month} ${year}.
                        </div>
                        
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 60%;">EQUIPMENT DETAILS</th>
                                    <th style="width: 40%;">ASSESSMENT</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${equipmentDetails.map(equipment => `
                                    <tr>
                                        <td>
                                            <strong>Unit:</strong> ${equipment.unitName}<br>
                                            <strong>Model:</strong> ${equipment.model}<br>
                                            <strong>SN:</strong> ${equipment.serialNumber}<br>
                                            <strong>PN:</strong> ${equipment.propertyNumber}
                                        </td>
                                        <td>
                                            <ul style="padding-left: 20px; margin: 0;">
                                                <li>${equipment.status.charAt(0).toUpperCase() + equipment.status.slice(1).toLowerCase()};</li>
                                                <li>${equipment.assessment}</li>
                                            </ul>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                        
                        <div>
                            Assessed and prepared by:
                            <div class="signature-section">
                                <div class="signature-line"></div>
                                <div style="font-weight: bold;">${assessorName}</div>
                                <div style="font-style: italic;">${assessorPosition}</div>
                            </div>
                            
                        </div>
                        
                        <div style="text-align: center; font-size: 10pt; color: #666; margin-top: 50px;">
                            PROPERTY AND SUPPLY SECTION COPY
                        </div>
                    </div>
                    
                    <!-- Page break for third copy -->
                    <div style="page-break-before: always;">
                        <div class="report-header">
                            <!-- Preloaded logo -->
                            <img src="${logoPreloader.src}" 
                                 alt="DSWD Logo" class="logo"
                                 style="visibility: visible !important; display: block !important;">
                            <div style="font-size: 11pt;">Republic of the Philippines</div>
                            <div style="font-size: 14pt; font-weight: bold;">DEPARTMENT OF SOCIAL WELFARE AND DEVELOPMENT</div>
                            <div style="font-size: 12pt;">Field Office No. V</div>
                            <div style="font-size: 11pt;">Embarcadero de Legazpi, Legazpi City</div>
                            
                            <div class="report-title">IT ASSESSMENT REPORT</div>
                        </div>
                        
                        <div class="assessment-statement">
                            The undersigned assessed ICT Equipment from <strong>${clientName}</strong> on the ${dayWithSuffix} day of ${month} ${year}.
                        </div>
                        
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 60%;">EQUIPMENT DETAILS</th>
                                    <th style="width: 40%;">ASSESSMENT</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${equipmentDetails.map(equipment => `
                                    <tr>
                                        <td>
                                            <strong>Unit:</strong> ${equipment.unitName}<br>
                                            <strong>Model:</strong> ${equipment.model}<br>
                                            <strong>SN:</strong> ${equipment.serialNumber}<br>
                                            <strong>PN:</strong> ${equipment.propertyNumber}
                                        </td>
                                        <td>
                                            <ul style="padding-left: 20px; margin: 0;">
                                                <li>${equipment.status.charAt(0).toUpperCase() + equipment.status.slice(1).toLowerCase()};</li>
                                                <li>${equipment.assessment}</li>
                                            </ul>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                        
                        <div>
                            Assessed and prepared by:
                            <div class="signature-section">
                                <div class="signature-line"></div>
                                <div style="font-weight: bold;">${assessorName}</div>
                                <div style="font-style: italic;">${assessorPosition}</div>
                            </div>
                            
                        </div>
                        
                        <div style="text-align: center; font-size: 10pt; color: #666; margin-top: 50px;">
                            USER'S COPY
                        </div>
                    </div>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.focus();
            
            // Wait a moment to ensure everything has loaded before printing
            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 300);
        }

        // Modern Bulk Assessment Functions
        function viewBulkAssessment(id) {
            if (!id) return;
            
            fetch(`../api/v1/itassess_view.php?id=${encodeURIComponent(id)}&user_id=<?php echo $userId; ?>`)
                .then(response => response.json())
                .then(response => {
                    if (!response.success || !response.data) {
                        throw new Error('Failed to load bulk assessment data');
                    }

                    const assessment = response.data;
                    
                    // Show comprehensive bulk assessment modal
                    showBulkAssessmentModal(assessment);
                })
                .catch(error => {
                    console.error('Bulk View Error:', error);
                    alert('Error loading bulk assessment: ' + error.message);
                });
        }

        function editBulkAssessment(id) {
            if (!id) return;
            
            // Redirect to add_assessment.php with edit mode for bulk
            const editUrl = `add_assessment.php?edit_id=${id}&mode=bulk`;
            window.location.href = editUrl;
        }

        function manageBulkClients(id) {
            if (!id) return;
            
            fetch(`../api/v1/itassess_view.php?id=${encodeURIComponent(id)}&user_id=<?php echo $userId; ?>`)
                .then(response => response.json())
                .then(response => {
                    if (!response.success || !response.data) {
                        throw new Error('Failed to load client data');
                    }

                    const assessment = response.data;
                    showBulkClientManagementModal(assessment);
                })
                .catch(error => {
                    console.error('Client Management Error:', error);
                    alert('Error loading client data: ' + error.message);
                });
        }

        function showAllClients(clientsString) {
            const clients = clientsString.split('|').filter(name => name.trim());
            
            const modal = `
                <div class="modal fade" id="allClientsModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title">
                                    <i class="material-icons me-2">groups</i>
                                    All Clients (${clients.length})
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3">
                                    ${clients.map((client, index) => `
                                        <div class="col-md-6">
                                            <div class="card h-100 border-info">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                            <i class="material-icons">person</i>
                                                        </div>
                                                        <div>
                                                            <h6 class="card-title mb-1">${client}</h6>
                                                            <small class="text-muted">Client #${index + 1}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            $('#allClientsModal').remove();
            $('body').append(modal);
            
            const modalInstance = new bootstrap.Modal(document.getElementById('allClientsModal'));
            modalInstance.show();
        }

        function showBulkAssessmentModal(assessment) {
            // Parse client data for bulk display
            const clients = assessment.client_name ? assessment.client_name.split(',').map(name => name.trim()).filter(name => name) : [];
            const locations = assessment.office_location ? assessment.office_location.split(',').map(loc => loc.trim()).filter(loc => loc) : [];
            const offices = assessment.office_name ? assessment.office_name.split(',').map(office => office.trim()).filter(office => office) : [];
            
            // Create client-location pairs
            const clientLocationPairs = clients.map((client, index) => ({
                client: client,
                location: locations[index] || locations[0] || 'N/A',
                office: offices[index] || offices[0] || 'N/A'
            }));

            const modal = `
                <div class="modal fade" id="bulkAssessmentModal" tabindex="-1">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title">
                                    <i class="material-icons me-2">folder_open</i>
                                    Bulk Assessment Details
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Assessment Overview -->
                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <div class="card border-info h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="material-icons me-2">info</i>Assessment Information</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-2">
                                                    <div class="col-12"><strong>Date:</strong> ${assessment.assessment_date ? new Date(assessment.assessment_date).toLocaleDateString('en-PH') : 'N/A'}</div>
                                                    <div class="col-12"><strong>Assessment Type:</strong> <span class="badge bg-info text-dark">Bulk Assessment</span></div>
                                                    <div class="col-12"><strong>Total Clients:</strong> ${clients.length}</div>
                                                    <div class="col-12"><strong>Total Equipment:</strong> <span class="badge bg-success">${assessment.equipment_count || 0} items</span></div>
                                                    <div class="col-12"><strong>Assessor:</strong> ${assessment.created_by_name || 'N/A'}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card border-success h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="material-icons me-2">groups</i>Clients & Locations</h6>
                                            </div>
                                            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                                ${clientLocationPairs.map((pair, index) => `
                                                    <div class="d-flex align-items-center mb-3 p-2 border rounded">
                                                        <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                            <i class="material-icons">person</i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="fw-bold">${pair.client}</div>
                                                            <small class="text-muted">
                                                                <i class="material-icons" style="font-size: 14px;">business</i> ${pair.office}
                                                            </small><br>
                                                            <small class="text-muted">
                                                                <i class="material-icons" style="font-size: 14px;">location_on</i> ${pair.location}
                                                            </small>
                                                        </div>
                                                        <span class="badge bg-light text-dark">#${index + 1}</span>
                                                    </div>
                                                `).join('')}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Equipment Summary by Status -->
                                <div class="row g-4 mb-4">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="material-icons me-2">analytics</i>Equipment Status Summary</h6>
                                            </div>
                                            <div class="card-body">
                                                <div id="bulkEquipmentStatusSummary">
                                                    <!-- Will be populated with status breakdown -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Equipment Details -->
                                <div class="row g-4">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0"><i class="material-icons me-2">computer</i>Equipment Details</h6>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-secondary" onclick="toggleBulkView('cards')" id="viewCardsBtn">
                                                        <i class="material-icons">view_module</i> Cards
                                                    </button>
                                                    <button class="btn btn-outline-secondary active" onclick="toggleBulkView('table')" id="viewTableBtn">
                                                        <i class="material-icons">table_rows</i> Table
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <!-- Cards View -->
                                                <div id="bulkEquipmentCards" style="display: none;">
                                                    <div class="row g-3" id="bulkEquipmentCardsContainer">
                                                        <!-- Equipment cards will be loaded here -->
                                                    </div>
                                                </div>
                                                
                                                <!-- Table View -->
                                                <div id="bulkEquipmentTable">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover" id="bulkEquipmentDataTable">
                                                            <thead>
                                                                <tr>
                                                                    <th>Client</th>
                                                                    <th>Category</th>
                                                                    <th>Unit Name</th>
                                                                    <th>Brand/Model</th>
                                                                    <th>Property No.</th>
                                                                    <th>Serial No.</th>
                                                                    <th>Status</th>
                                                                    <th>Assessment</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="bulkEquipmentTableBody">
                                                                <!-- Equipment data will be loaded here -->
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Files Section -->
                                <div class="row g-4 mt-2">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="material-icons me-2">attach_file</i>Assessment Files</h6>
                                            </div>
                                            <div class="card-body">
                                                <div id="bulkAssessmentFiles">
                                                    <!-- Files will be loaded here -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-primary" onclick="editBulkAssessment(${assessment.id})">
                                    <i class="material-icons me-1">edit_note</i> Edit Bulk Assessment
                                </button>
                                <button type="button" class="btn btn-outline-success" onclick="exportBulkAssessment(${assessment.id})">
                                    <i class="material-icons me-1">file_download</i> Export Report
                                </button>
                                <button type="button" class="btn btn-success" onclick="printBulkAssessment(${assessment.id})">
                                    <i class="material-icons me-1">print</i> Print
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            $('#bulkAssessmentModal').remove();
            $('body').append(modal);
            
            // Store assessment data globally for client equipment filtering
            window.currentBulkAssessmentData = assessment;
            
            // Load equipment data and show modal
            loadBulkEquipmentData(assessment);
            loadBulkAssessmentFiles(assessment);
            
            const modalInstance = new bootstrap.Modal(document.getElementById('bulkAssessmentModal'));
            modalInstance.show();
        }

        function loadBulkEquipmentData(assessment) {
            const equipmentDetails = assessment.equipment_details || [];
            const clients = assessment.client_name ? assessment.client_name.split(',').map(name => name.trim()).filter(name => name) : [];
            
            // Load status summary
            loadBulkStatusSummary(equipmentDetails);
            
            // Load equipment table
            const tableBody = $('#bulkEquipmentTableBody');
            tableBody.empty();
            
            if (equipmentDetails && equipmentDetails.length > 0) {
                equipmentDetails.forEach((eq, index) => {
                    // For bulk assessments, map each equipment to its corresponding client
                    // If there are more equipment than clients, cycle through the clients
                    const clientName = clients.length > 0 ? 
                        (clients[index] || clients[index % clients.length] || 'N/A') : 'N/A';
                    
                    const category = eq.category || eq.equipment_type || 'N/A';
                    const unitName = eq.unit_name || eq.computer_hostname || eq.hostname || 'N/A';
                    const brandModel = `${eq.brand || 'N/A'} ${eq.model || ''}`.trim();
                    const propertyNumber = eq.property_number || 'N/A';
                    const serialNumber = eq.serial_number || 'N/A';
                    const status = eq.status || eq.inventory_status || 'unknown';
                    const assessment = eq.assessment || eq.inventory_findings || 'N/A';
                    
                    const statusClass = status.toLowerCase().replace(/\s+/g, '-');
                    const statusText = status.charAt(0).toUpperCase() + status.slice(1).toLowerCase();
                    
                    // Generate a color for the client based on their index to help distinguish
                    const clientColors = ['info', 'success', 'warning', 'danger', 'primary', 'secondary'];
                    const clientColorIndex = clients.indexOf(clientName) % clientColors.length;
                    const clientColor = clientColors[clientColorIndex];
                    
                    tableBody.append(`
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="material-icons text-${clientColor} me-2">person</i>
                                    <strong class="text-${clientColor}">${clientName}</strong>
                                    <small class="text-muted ms-2">#${clients.indexOf(clientName) + 1}</small>
                                </div>
                            </td>
                            <td>${category}</td>
                            <td>${unitName}</td>
                            <td>${brandModel}</td>
                            <td><code>${propertyNumber}</code></td>
                            <td><code>${serialNumber}</code></td>
                            <td>
                                <span class="status-badge status-${statusClass}">
                                    ${statusText}
                                </span>
                            </td>
                            <td><small>${assessment}</small></td>
                            <td>
                                <button class="btn btn-xs btn-outline-info" onclick="viewEquipmentDetails(${index})" title="View Details">
                                    <i class="material-icons" style="font-size: 12px;">visibility</i>
                                </button>
                                ${eq.image_path ? `<a href="../uploads/itassess/${eq.image_path}" target="_blank" class="btn btn-xs btn-outline-primary ms-1" title="View Image"><i class="material-icons" style="font-size: 12px;">image</i></a>` : ''}
                                ${eq.pdf_path ? `<a href="../uploads/itassess/${eq.pdf_path}" target="_blank" class="btn btn-xs btn-outline-danger ms-1" title="View PDF"><i class="material-icons" style="font-size: 12px;">picture_as_pdf</i></a>` : ''}
                            </td>
                        </tr>
                    `);
                });
            } else {
                tableBody.append(`
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="material-icons" style="font-size: 48px; opacity: 0.5;">computer_off</i>
                            <p class="mt-2">No equipment details available</p>
                        </td>
                    </tr>
                `);
            }
            
            // Load equipment cards
            loadBulkEquipmentCards(equipmentDetails, clients);
        }

        function loadBulkStatusSummary(equipmentDetails) {
            const statusCounts = {};
            let totalEquipment = 0;
            
            equipmentDetails.forEach(eq => {
                const status = eq.status || eq.inventory_status || 'unknown';
                statusCounts[status] = (statusCounts[status] || 0) + 1;
                totalEquipment++;
            });
            
            const summaryContainer = $('#bulkEquipmentStatusSummary');
            summaryContainer.empty();
            
            if (totalEquipment > 0) {
                const statusHtml = Object.entries(statusCounts).map(([status, count]) => {
                    const percentage = ((count / totalEquipment) * 100).toFixed(1);
                    const statusClass = status.toLowerCase().replace(/\s+/g, '-');
                    const statusText = status.charAt(0).toUpperCase() + status.slice(1).toLowerCase();
                    
                    return `
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body text-center">
                                    <div class="h4 mb-2">${count}</div>
                                    <span class="status-badge status-${statusClass} mb-2">${statusText}</span>
                                    <div class="small text-muted">${percentage}% of total</div>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
                
                summaryContainer.html(`
                    <div class="row g-3">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-primary bg-primary text-white h-100">
                                <div class="card-body text-center">
                                    <div class="h4 mb-2">${totalEquipment}</div>
                                    <div class="fw-bold">Total Equipment</div>
                                    <div class="small">100% Coverage</div>
                                </div>
                            </div>
                        </div>
                        ${statusHtml}
                    </div>
                `);
            } else {
                summaryContainer.html('<p class="text-muted">No equipment data available for status summary.</p>');
            }
        }

        function loadBulkEquipmentCards(equipmentDetails, clients) {
            const cardsContainer = $('#bulkEquipmentCardsContainer');
            cardsContainer.empty();
            
            if (equipmentDetails && equipmentDetails.length > 0) {
                equipmentDetails.forEach((eq, index) => {
                    // For bulk assessments, map each equipment to its corresponding client
                    // If there are more equipment than clients, cycle through the clients
                    const clientName = clients.length > 0 ? 
                        (clients[index] || clients[index % clients.length] || 'N/A') : 'N/A';
                    
                    const status = eq.status || eq.inventory_status || 'unknown';
                    const statusClass = status.toLowerCase().replace(/\s+/g, '-');
                    const statusText = status.charAt(0).toUpperCase() + status.slice(1).toLowerCase();
                    
                    // Generate a color for the client based on their index to help distinguish
                    const clientColors = ['info', 'success', 'warning', 'danger', 'primary', 'secondary'];
                    const clientColorIndex = clients.indexOf(clientName) % clientColors.length;
                    const clientColor = clientColors[clientColorIndex];
                    
                    const card = `
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100 equipment-card">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <small class="text-${clientColor} fw-bold">
                                        <i class="material-icons" style="font-size: 14px;">person</i> ${clientName}
                                        <span class="badge bg-${clientColor} text-white ms-1">#${clients.indexOf(clientName) + 1}</span>
                                    </small>
                                    <button class="btn btn-xs btn-outline-info" onclick="viewEquipmentDetails(${index})">
                                        <i class="material-icons" style="font-size: 12px;">visibility</i>
                                    </button>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title text-truncate">${eq.category || eq.equipment_type || 'Equipment'}</h6>
                                    <div class="small">
                                        <div><strong>Unit:</strong> ${eq.unit_name || eq.computer_hostname || 'N/A'}</div>
                                        <div><strong>Model:</strong> ${eq.model || 'N/A'}</div>
                                        <div><strong>Property:</strong> <code>${eq.property_number || 'N/A'}</code></div>
                                        <div><strong>Status:</strong> <span class="status-badge status-${statusClass}">${statusText}</span></div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="btn-group btn-group-sm w-100">
                                        ${eq.image_path ? `<a href="../uploads/itassess/${eq.image_path}" target="_blank" class="btn btn-outline-primary flex-fill"><i class="material-icons" style="font-size: 12px;">image</i></a>` : ''}
                                        ${eq.pdf_path ? `<a href="../uploads/itassess/${eq.pdf_path}" target="_blank" class="btn btn-outline-danger flex-fill"><i class="material-icons" style="font-size: 12px;">picture_as_pdf</i></a>` : ''}
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    cardsContainer.append(card);
                });
            } else {
                cardsContainer.html(`
                    <div class="col-12 text-center text-muted py-4">
                        <i class="material-icons" style="font-size: 48px; opacity: 0.5;">computer_off</i>
                        <p class="mt-2">No equipment cards to display</p>
                    </div>
                `);
            }
        }

        function loadBulkAssessmentFiles(assessment) {
            const filesContainer = $('#bulkAssessmentFiles');
            filesContainer.empty();
            
            let hasFiles = false;
            
            // Check for assessment-level files
            let pdfPath = assessment.pdf_path || assessment.dtr_path || null;
            let imagePath = assessment.image_path || assessment.img_path || null;
            
            // Check equipment-level files
            const equipmentFiles = [];
            if (assessment.equipment_details && assessment.equipment_details.length > 0) {
                assessment.equipment_details.forEach((eq, index) => {
                    if (eq.pdf_path || eq.image_path) {
                        equipmentFiles.push({
                            index: index,
                            client: assessment.client_name ? assessment.client_name.split(',')[index] || 'Client ' + (index + 1) : 'Client ' + (index + 1),
                            pdf_path: eq.pdf_path,
                            image_path: eq.image_path
                        });
                    }
                });
            }
            
            if (pdfPath || imagePath || equipmentFiles.length > 0) {
                hasFiles = true;
                
                let filesHtml = '<div class="row g-3">';
                
                // Assessment-level files
                if (pdfPath || imagePath) {
                    filesHtml += '<div class="col-12"><h6 class="text-primary">Assessment Files</h6></div>';
                    
                    if (pdfPath) {
                        const fileName = pdfPath.includes('/') ? pdfPath.split('/').pop() : pdfPath;
                        filesHtml += `
                            <div class="col-md-6">
                                <div class="card border-danger">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="material-icons text-danger me-3" style="font-size: 32px;">picture_as_pdf</i>
                                            <div class="flex-grow-1">
                                                <div class="fw-bold">${fileName}</div>
                                                <small class="text-muted">Assessment PDF</small>
                                            </div>
                                            <div class="btn-group btn-group-sm">
                                                <a href="../uploads/itassess/${fileName}" target="_blank" class="btn btn-outline-danger">
                                                    <i class="material-icons">open_in_new</i>
                                                </a>
                                                <a href="../uploads/itassess/${fileName}" download class="btn btn-outline-secondary">
                                                    <i class="material-icons">download</i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                    
                    if (imagePath) {
                        const fileName = imagePath.includes('/') ? imagePath.split('/').pop() : imagePath;
                        filesHtml += `
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="material-icons text-primary me-3" style="font-size: 32px;">image</i>
                                            <div class="flex-grow-1">
                                                <div class="fw-bold">${fileName}</div>
                                                <small class="text-muted">Assessment Image</small>
                                            </div>
                                            <div class="btn-group btn-group-sm">
                                                <a href="../uploads/itassess/${fileName}" target="_blank" class="btn btn-outline-primary">
                                                    <i class="material-icons">open_in_new</i>
                                                </a>
                                                <a href="../uploads/itassess/${fileName}" download class="btn btn-outline-secondary">
                                                    <i class="material-icons">download</i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                }
                
                // Equipment-level files
                if (equipmentFiles.length > 0) {
                    filesHtml += '<div class="col-12 mt-3"><h6 class="text-success">Equipment Files</h6></div>';
                    
                    equipmentFiles.forEach(file => {
                        if (file.pdf_path) {
                            filesHtml += `
                                <div class="col-md-6">
                                    <div class="card border-warning">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <i class="material-icons text-warning me-3" style="font-size: 32px;">picture_as_pdf</i>
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold">${file.pdf_path}</div>
                                                    <small class="text-muted">${file.client} - Equipment PDF</small>
                                                </div>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="../uploads/itassess/${file.pdf_path}" target="_blank" class="btn btn-outline-warning">
                                                        <i class="material-icons">open_in_new</i>
                                                    </a>
                                                    <a href="../uploads/itassess/${file.pdf_path}" download class="btn btn-outline-secondary">
                                                        <i class="material-icons">download</i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }
                        
                        if (file.image_path) {
                            filesHtml += `
                                <div class="col-md-6">
                                    <div class="card border-info">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <i class="material-icons text-info me-3" style="font-size: 32px;">image</i>
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold">${file.image_path}</div>
                                                    <small class="text-muted">${file.client} - Equipment Image</small>
                                                </div>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="../uploads/itassess/${file.image_path}" target="_blank" class="btn btn-outline-info">
                                                        <i class="material-icons">open_in_new</i>
                                                    </a>
                                                    <a href="../uploads/itassess/${file.image_path}" download class="btn btn-outline-secondary">
                                                        <i class="material-icons">download</i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }
                    });
                }
                
                filesHtml += '</div>';
                filesContainer.html(filesHtml);
            }
            
            if (!hasFiles) {
                filesContainer.html(`
                    <div class="text-center text-muted py-4">
                        <i class="material-icons" style="font-size: 48px; opacity: 0.5;">attach_file</i>
                        <p class="mt-2">No files attached to this bulk assessment</p>
                    </div>
                `);
            }
        }

        function toggleBulkView(viewType) {
            if (viewType === 'cards') {
                $('#bulkEquipmentTable').hide();
                $('#bulkEquipmentCards').show();
                $('#viewTableBtn').removeClass('active');
                $('#viewCardsBtn').addClass('active');
            } else {
                $('#bulkEquipmentCards').hide();
                $('#bulkEquipmentTable').show();
                $('#viewCardsBtn').removeClass('active');
                $('#viewTableBtn').addClass('active');
            }
        }

        function showBulkClientManagementModal(assessment) {
            // Enhanced bulk client management interface
            const clients = assessment.client_name ? assessment.client_name.split(',').map(name => name.trim()).filter(name => name) : [];
            const locations = assessment.office_location ? assessment.office_location.split(',').map(loc => loc.trim()).filter(loc => loc) : [];
            const offices = assessment.office_name ? assessment.office_name.split(',').map(office => office.trim()).filter(office => office) : [];
            const equipmentDetails = assessment.equipment_details || [];
            
            // Create client equipment mapping
            const clientEquipmentMap = {};
            equipmentDetails.forEach((eq, index) => {
                // Map equipment to clients (cycle through clients if more equipment than clients)
                const clientName = clients.length > 0 ? 
                    (clients[index] || clients[index % clients.length] || 'Unknown Client') : 'Unknown Client';
                
                if (!clientEquipmentMap[clientName]) {
                    clientEquipmentMap[clientName] = [];
                }
                clientEquipmentMap[clientName].push(eq);
            });
            
            const modal = `
                <div class="modal fade" id="bulkClientManagementModal" tabindex="-1">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">
                                    <i class="material-icons me-2">manage_accounts</i>
                                    Bulk Client Management
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-4">
                                    <div class="col-md-8">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">
                                                    <i class="material-icons me-2">group</i>
                                                    Client Details & Equipment Assignment
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Client Name</th>
                                                                <th>Office</th>
                                                                <th>Location</th>
                                                                <th>Equipment Count</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            ${clients.map((client, index) => {
                                                                const clientEquipmentCount = clientEquipmentMap[client] ? clientEquipmentMap[client].length : 0;
                                                                const clientColors = ['primary', 'success', 'warning', 'danger', 'info', 'secondary'];
                                                                const clientColor = clientColors[index % clientColors.length];
                                                                
                                                                return `
                                                                    <tr>
                                                                        <td><span class="badge bg-${clientColor}">${index + 1}</span></td>
                                                                        <td>
                                                                            <strong class="text-${clientColor}">${client}</strong>
                                                                            <br><small class="text-muted">Client ID: ${index + 1}</small>
                                                                        </td>
                                                                        <td>${offices[index] || offices[0] || 'N/A'}</td>
                                                                        <td>${locations[index] || locations[0] || 'N/A'}</td>
                                                                        <td>
                                                                            <span class="badge bg-info">
                                                                                <i class="material-icons me-1" style="font-size: 14px;">computer</i>
                                                                                ${clientEquipmentCount} items
                                                                            </span>
                                                                        </td>
                                                                        <td>
                                                                            <button class="btn btn-xs btn-outline-info" onclick="viewClientEquipment(${assessment.id}, '${client}')" title="View Equipment">
                                                                                <i class="material-icons" style="font-size: 12px;">computer</i>
                                                                            </button>
                                                                            <button class="btn btn-xs btn-outline-success ms-1" onclick="showClientEquipmentDetails('${client}')" title="Equipment Details">
                                                                                <i class="material-icons" style="font-size: 12px;">list</i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                `;
                                                            }).join('')}
                                                        </tbody>
                                                    </table>
                                                </div>
                                                
                                                <!-- Equipment Summary by Client -->
                                                <div class="mt-4">
                                                    <h6 class="mb-3">
                                                        <i class="material-icons me-2">analytics</i>
                                                        Equipment Distribution by Client
                                                    </h6>
                                                    <div class="row g-3">
                                                        ${clients.map((client, index) => {
                                                            const clientEquipment = clientEquipmentMap[client] || [];
                                                            const clientColors = ['primary', 'success', 'warning', 'danger', 'info', 'secondary'];
                                                            const clientColor = clientColors[index % clientColors.length];
                                                            
                                                            // Count equipment by status for this client
                                                            const statusCounts = {};
                                                            clientEquipment.forEach(eq => {
                                                                const status = eq.status || eq.inventory_status || 'unknown';
                                                                statusCounts[status] = (statusCounts[status] || 0) + 1;
                                                            });
                                                            
                                                            return `
                                                                <div class="col-md-6 col-lg-4">
                                                                    <div class="card border-${clientColor} h-100">
                                                                        <div class="card-header bg-${clientColor} text-white">
                                                                            <h6 class="mb-0">
                                                                                <i class="material-icons me-2">person</i>
                                                                                ${client}
                                                                            </h6>
                                                                        </div>
                                                                        <div class="card-body">
                                                                            <div class="text-center mb-3">
                                                                                <div class="h4 text-${clientColor}">${clientEquipment.length}</div>
                                                                                <small class="text-muted">Total Equipment</small>
                                                                            </div>
                                                                            <div class="equipment-status-breakdown">
                                                                                ${Object.entries(statusCounts).map(([status, count]) => {
                                                                                    const statusClass = status.toLowerCase().replace(/\s+/g, '-');
                                                                                    const statusText = status.charAt(0).toUpperCase() + status.slice(1);
                                                                                    return `
                                                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                                                            <small class="text-muted">${statusText}:</small>
                                                                                            <span class="badge bg-light text-dark">${count}</span>
                                                                                        </div>
                                                                                    `;
                                                                                }).join('')}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            `;
                                                        }).join('')}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">
                                                    <i class="material-icons me-2">summarize</i>
                                                    Assessment Summary
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <span>Total Clients:</span>
                                                        <strong class="text-primary">${clients.length}</strong>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <span>Total Equipment:</span>
                                                        <strong class="text-success">${equipmentDetails.length}</strong>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <span>Avg Equipment per Client:</span>
                                                        <strong class="text-info">${clients.length > 0 ? Math.round((equipmentDetails.length / clients.length) * 10) / 10 : 0}</strong>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <span>Unique Offices:</span>
                                                        <strong class="text-warning">${[...new Set(offices.filter(o => o))].length}</strong>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <span>Unique Locations:</span>
                                                        <strong class="text-danger">${[...new Set(locations.filter(l => l))].length}</strong>
                                                    </div>
                                                </div>
                                                
                                                <hr>
                                                
                                                <div class="mt-3">
                                                    <h6 class="mb-3">Quick Actions</h6>
                                                    <div class="d-grid gap-2">
                                                        <button class="btn btn-outline-primary btn-sm" onclick="exportClientReport(${assessment.id})">
                                                            <i class="material-icons me-1">file_download</i> Export Report
                                                        </button>
                                                        <button class="btn btn-outline-success btn-sm" onclick="generateClientSummary(${assessment.id})">
                                                            <i class="material-icons me-1">summarize</i> Generate Summary
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-primary" onclick="editBulkAssessment(${assessment.id})">
                                    <i class="material-icons me-1">edit</i> Edit Assessment
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            $('#bulkClientManagementModal').remove();
            $('body').append(modal);
            
            const modalInstance = new bootstrap.Modal(document.getElementById('bulkClientManagementModal'));
            modalInstance.show();
        }

        function viewClientEquipment(assessmentId, clientName) {
            // Enhanced client equipment viewer
            if (!window.currentBulkAssessmentData) {
                alert('Assessment data not available. Please reload the bulk assessment view.');
                return;
            }
            
            const assessment = window.currentBulkAssessmentData;
            const clients = assessment.client_name ? assessment.client_name.split(',').map(name => name.trim()).filter(name => name) : [];
            const equipmentDetails = assessment.equipment_details || [];
            
            // Filter equipment for this specific client
            const clientEquipment = [];
            equipmentDetails.forEach((eq, index) => {
                const equipmentClientName = clients.length > 0 ? 
                    (clients[index] || clients[index % clients.length] || 'Unknown Client') : 'Unknown Client';
                
                if (equipmentClientName === clientName) {
                    clientEquipment.push({...eq, equipmentIndex: index});
                }
            });
            
            // Create client equipment modal
            const modal = `
                <div class="modal fade" id="clientEquipmentModal" tabindex="-1">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title">
                                    <i class="material-icons me-2">computer</i>
                                    Equipment for ${clientName}
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <div class="alert alert-info">
                                        <i class="material-icons me-2">info</i>
                                        <strong>${clientName}</strong> has <strong>${clientEquipment.length}</strong> equipment item(s) assigned.
                                    </div>
                                </div>
                                
                                ${clientEquipment.length > 0 ? `
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Category</th>
                                                    <th>Unit Name</th>
                                                    <th>Brand/Model</th>
                                                    <th>Property No.</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Assessment</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${clientEquipment.map(eq => {
                                                    const status = eq.status || eq.inventory_status || 'unknown';
                                                    const statusClass = status.toLowerCase().replace(/\s+/g, '-');
                                                    const statusText = status.charAt(0).toUpperCase() + status.slice(1).toLowerCase();
                                                    const brandModel = `${eq.brand || 'N/A'} ${eq.model || ''}`.trim();
                                                    
                                                    return `
                                                        <tr>
                                                            <td>${eq.category || eq.equipment_type || 'N/A'}</td>
                                                            <td>${eq.unit_name || eq.computer_hostname || eq.hostname || 'N/A'}</td>
                                                            <td>${brandModel}</td>
                                                            <td><code>${eq.property_number || 'N/A'}</code></td>
                                                            <td><code>${eq.serial_number || 'N/A'}</code></td>
                                                            <td><span class="status-badge status-${statusClass}">${statusText}</span></td>
                                                            <td><small>${eq.assessment || eq.inventory_findings || 'N/A'}</small></td>
                                                            <td>
                                                                <button class="btn btn-xs btn-outline-info" onclick="viewEquipmentDetails(${eq.equipmentIndex})" title="View Details">
                                                                    <i class="material-icons" style="font-size: 12px;">visibility</i>
                                                                </button>
                                                                ${eq.image_path ? `<a href="../uploads/itassess/${eq.image_path}" target="_blank" class="btn btn-xs btn-outline-primary ms-1" title="View Image"><i class="material-icons" style="font-size: 12px;">image</i></a>` : ''}
                                                                ${eq.pdf_path ? `<a href="../uploads/itassess/${eq.pdf_path}" target="_blank" class="btn btn-xs btn-outline-danger ms-1" title="View PDF"><i class="material-icons" style="font-size: 12px;">picture_as_pdf</i></a>` : ''}
                                                            </td>
                                                        </tr>
                                                    `;
                                                }).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                ` : `
                                    <div class="text-center text-muted py-4">
                                        <i class="material-icons" style="font-size: 48px; opacity: 0.5;">computer_off</i>
                                        <p class="mt-2">No equipment found for this client</p>
                                    </div>
                                `}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            $('#clientEquipmentModal').remove();
            $('body').append(modal);
            
            const modalInstance = new bootstrap.Modal(document.getElementById('clientEquipmentModal'));
            modalInstance.show();
        }

        function showClientEquipmentDetails(clientName) {
            alert(`Detailed equipment analysis for ${clientName} will be implemented here.\n\nThis will show:\n- Equipment specifications\n- Status breakdown\n- Assessment history\n- Maintenance recommendations`);
        }

        function exportClientReport(assessmentId) {
            alert(`Export client report for assessment ${assessmentId}\n\nThis will generate a detailed report showing:\n- Individual client summaries\n- Equipment breakdowns per client\n- Status analysis\n- Recommendations`);
        }

        function generateClientSummary(assessmentId) {
            alert(`Generate client summary for assessment ${assessmentId}\n\nThis will create:\n- Executive summary\n- Client-wise equipment overview\n- Status dashboard\n- Action items`);
        }

        function exportBulkAssessment(assessmentId) {
            // Placeholder for bulk assessment export functionality
            alert(`Export bulk assessment ${assessmentId}\n\nThis will generate a comprehensive report including all clients, equipment, and assessment details.`);
        }

        function printBulkAssessment(assessmentId) {
            // Enhanced print functionality for bulk assessments
            if (assessmentId) {
                const printUrl = `print_assessment.php?id=${assessmentId}&type=bulk`;
                window.open(printUrl, '_blank');
            } else {
                alert('No bulk assessment selected for printing.');
            }
        }

        // Enhanced Equipment Details Functions
        let currentEquipmentData = [];

        function loadEquipmentDetailsCards(equipmentDetails) {
            currentEquipmentData = equipmentDetails || [];
            const container = $('#equipmentDetailsContainer');
            container.empty();

            if (equipmentDetails && equipmentDetails.length > 0) {
                equipmentDetails.forEach((eq, index) => {
                    const statusClass = (eq.status || eq.inventory_status || 'unknown').toLowerCase().replace(/\s+/g, '-');
                    const statusText = (eq.status || eq.inventory_status) ? 
                        (eq.status || eq.inventory_status).charAt(0).toUpperCase() + 
                        (eq.status || eq.inventory_status).slice(1).toLowerCase() : 'Unknown';
                    const statusBadge = `<span class="status-badge status-${statusClass}">${statusText}</span>`;
                    
                    const card = `
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 equipment-card" data-equipment-index="${index}">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 text-truncate">
                                        <span class="material-icons align-middle me-1">computer</span>
                                        ${eq.category || eq.equipment_type || 'Equipment'}
                                    </h6>
                                    <button class="btn btn-sm btn-outline-info" onclick="viewEquipmentDetails(${index})" title="View Full Details">
                                        <span class="material-icons" style="font-size: 16px;">open_in_new</span>
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <strong class="text-primary">${eq.unit_name || eq.computer_hostname || eq.hostname || 'N/A'}</strong>
                                    </div>
                                    <div class="row g-2 small">
                                        <div class="col-12">
                                            <strong>Model:</strong> ${eq.model || 'N/A'}
                                        </div>
                                        <div class="col-12">
                                            <strong>Serial:</strong> ${eq.serial_number || 'N/A'}
                                        </div>
                                        <div class="col-12">
                                            <strong>Property No:</strong> ${eq.property_number || 'N/A'}
                                        </div>
                                        <div class="col-12">
                                            <strong>Brand:</strong> ${eq.brand || 'N/A'}
                                        </div>
                                        <div class="col-12">
                                            <strong>Assigned To:</strong> ${eq.assigned_to || eq.employee_name || 'N/A'}
                                        </div>
                                        <div class="col-12">
                                            <strong>Status:</strong> ${statusBadge}
                                        </div>
                                        ${(eq.assessment || eq.inventory_findings) ? `<div class="col-12"><strong>Assessment:</strong> <small>${eq.assessment || eq.inventory_findings}</small></div>` : ''}
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">Click to view details</small>
                                        <div class="btn-group btn-group-sm">
                                            ${eq.image_path ? `<a href="../uploads/itassess/${eq.image_path}" target="_blank" class="btn btn-outline-primary" title="View Image"><i class="material-icons" style="font-size: 14px;">image</i></a>` : ''}
                                            ${eq.pdf_path ? `<a href="../uploads/itassess/${eq.pdf_path}" target="_blank" class="btn btn-outline-danger" title="View PDF"><i class="material-icons" style="font-size: 14px;">picture_as_pdf</i></a>` : ''}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(card);
                });
            } else {
                container.append(`
                    <div class="col-12">
                        <div class="text-center text-muted py-4">
                            <span class="material-icons" style="font-size: 48px; opacity: 0.5;">computer_off</span>
                            <p class="mt-2">No equipment details available</p>
                        </div>
                    </div>
                `);
            }
        }

        function viewEquipmentDetails(equipmentIndex) {
            if (!currentEquipmentData || !currentEquipmentData[equipmentIndex]) {
                alert('Equipment data not available');
                return;
            }

            const equipment = currentEquipmentData[equipmentIndex];
            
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

            // Populate all equipment detail fields with comprehensive data
            $('#equipmentModalCategory').text(equipment.category || equipment.equipment_type || 'N/A');
            $('#equipmentModalSubCategory').text(equipment.subcategory || equipment.type || equipment.acquisition_type || 'N/A');
            $('#equipmentModalBrand').text(equipment.brand || 'N/A');
            $('#equipmentModalModel').text(equipment.model || 'N/A');
            
            $('#equipmentModalPropertyNumber').text(equipment.property_number || 'N/A');
            $('#equipmentModalSerialNumber').text(equipment.serial_number || 'N/A');
            $('#equipmentModalMacAddress').text(equipment.mac_address || equipment.lan_mac_address || equipment.wireless_mac_address || 'N/A');
            
            $('#equipmentModalProcessor').text(equipment.processor || equipment.cpu || 'N/A');
            $('#equipmentModalMemory').text(equipment.memory || equipment.ram || (equipment.ram_gb ? `${equipment.ram_gb}GB` : 'N/A'));
            $('#equipmentModalStorage').text(equipment.storage || equipment.hard_drive || 'N/A');
            $('#equipmentModalOperatingSystem').text(equipment.operating_system || equipment.os || 'N/A');
            
            $('#equipmentModalAssignedTo').text(equipment.assigned_to || equipment.employee_name || equipment.user || 'N/A');
            $('#equipmentModalPosition').text(equipment.position || 'N/A');
            
            // Map and set office name/division
            const mappedDivision = divisionMapping[equipment.division] || equipment.division || equipment.office || 'N/A';
            $('#equipmentModalOfficeName').text(mappedDivision);
            
            // Map and set office location
            const mappedLocation = locationMapping[equipment.location] || equipment.location || equipment.site_name || 'N/A';
            $('#equipmentModalOfficeLocation').text(mappedLocation);
            
            $('#equipmentModalSite').text(equipment.site || equipment.site_name || 'N/A');
            $('#equipmentModalDomain').text(equipment.domain || equipment.domain_name || 'N/A');
            
            // Status and assessment with comprehensive data
            const statusClass = 'status-' + (equipment.status || equipment.inventory_status || 'unknown').toLowerCase().replace(/\s+/g, '-');
            const statusText = (equipment.status || equipment.inventory_status) ? 
                (equipment.status || equipment.inventory_status).charAt(0).toUpperCase() + 
                (equipment.status || equipment.inventory_status).slice(1).toLowerCase() : 'Unknown';
            $('#equipmentModalStatus').html(`<span class="status-badge ${statusClass}">${statusText}</span>`);
            
            $('#equipmentModalAssessmentDate').text(equipment.assessment_date || equipment.date_assessed || equipment.recent_assessment_date || 'N/A');
            $('#equipmentModalAssessedBy').text(equipment.assessed_by || equipment.assessor || equipment.assessment_conducted_by || 'N/A');
            $('#equipmentModalFindings').text(equipment.findings || equipment.assessment || equipment.inventory_findings || 'No findings recorded');
            $('#equipmentModalRemarks').text(equipment.remarks || equipment.notes || equipment.inventory_remarks || equipment.assessment_remarks || 'No remarks available');
            
            // Technical details with comprehensive mapping
            $('#equipmentModalHostname').text(equipment.hostname || equipment.computer_name || equipment.computer_hostname || equipment.unit_name || 'N/A');
            $('#equipmentModalAdminType').text(equipment.admin_type || equipment.administration_type || 'N/A');
            $('#equipmentModalXDR').text(equipment.with_xdr || equipment.xdr || 'N/A');
            $('#equipmentModalEndpointSecurity').text(equipment.endpoint_security || equipment.antivirus || 'N/A');
            $('#equipmentModalWirelessMac').text(equipment.wireless_mac || equipment.wifi_mac || equipment.wireless_mac_address || 'N/A');
            $('#equipmentModalDateModified').text(equipment.date_modified || equipment.last_updated || equipment.updated_at || 'N/A');
            
            // Additional fields specific to comprehensive inventory data
            if (equipment.ad_user) {
                // Add AD User field if we have space or create additional section
                if (!$('#equipmentModalADUser').length) {
                    $('#equipmentModalHostname').parent().after(`
                        <div class="col-md-6">
                            <label class="form-label text-muted">AD User</label>
                            <div class="fw-bold" id="equipmentModalADUser">${equipment.ad_user}</div>
                        </div>
                    `);
                } else {
                    $('#equipmentModalADUser').text(equipment.ad_user);
                }
            }
            
            if (equipment.program_section) {
                if (!$('#equipmentModalProgramSection').length) {
                    $('#equipmentModalPosition').parent().after(`
                        <div class="col-md-6">
                            <label class="form-label text-muted">Program/Section</label>
                            <div class="fw-bold" id="equipmentModalProgramSection">${equipment.program_section}</div>
                        </div>
                    `);
                } else {
                    $('#equipmentModalProgramSection').text(equipment.program_section);
                }
            }
            
            if (equipment.device_custodian) {
                if (!$('#equipmentModalDeviceCustodian').length) {
                    $('#equipmentModalAssignedTo').parent().after(`
                        <div class="col-md-6">
                            <label class="form-label text-muted">Device Custodian</label>
                            <div class="fw-bold" id="equipmentModalDeviceCustodian">${equipment.device_custodian}</div>
                        </div>
                    `);
                } else {
                    $('#equipmentModalDeviceCustodian').text(equipment.device_custodian);
                }
            }
            
            // Show the equipment detail modal
            const equipmentDetailModal = new bootstrap.Modal(document.getElementById('equipmentDetailModal'));
            equipmentDetailModal.show();
        }

        function editEquipmentDetails() {
            // Placeholder for equipment editing functionality
            alert('Equipment editing functionality will be implemented here');
        }
    </script>
</body>
</html>
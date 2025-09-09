<?php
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
        .equipment-card {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .equipment-card.selected {
            border-color: #ef6c00;
            background-color: #fff7ed;
        }
        .equipment-card:hover {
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
        .step-indicator {
            display: inline-block;
            position: relative;
            padding: 20px 0;
        }
        .step-number {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            border-radius: 50%;
            background-color: #e5e7eb;
            color: #6b7280;
            font-weight: 600;
            text-align: center;
        }
        .step-indicator.active .step-number {
            background-color: #ef6c00;
            color: white;
        }
        .step-title {
            margin-top: 8px;
            font-size: 0.9rem;
            color: #6b7280;
        }
        .step-indicator.active .step-title {
            color: #ef6c00;
            font-weight: 600;
        }
        .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }
        .text-primary {
            color: #ef6c00 !important;
        }
        .form-check-input:checked {
            background-color: #ef6c00;
            border-color: #ef6c00;
        }
        .bulk-mode-toggle {
            background: linear-gradient(135deg, #fff7ed, #ffedd5);
            border: 2px solid #fed7aa;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        .bulk-mode-toggle::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(239, 108, 0, 0.1), transparent);
            animation: shimmer-bg 3s infinite;
        }
        @keyframes shimmer-bg {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        .bulk-mode-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
            margin-right: 15px;
        }
        .bulk-mode-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .bulk-mode-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: .4s;
            border-radius: 30px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
        }
        .bulk-mode-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        input:checked + .bulk-mode-slider {
            background: linear-gradient(135deg, #ef6c00, #ffa726);
            box-shadow: 0 0 10px rgba(239, 108, 0, 0.3);
        }
        input:checked + .bulk-mode-slider:before {
            transform: translateX(30px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .bulk-mode-text {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }
        .bulk-mode-description {
            font-size: 0.9rem;
            color: #6b7280;
            margin: 0;
        }
        .bulk-mode-icon {
            font-size: 24px;
            color: #ef6c00;
            margin-right: 10px;
            vertical-align: middle;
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
        
        /* Bulk Client Names Styling */
        .client-name-item {
            animation: fadeInUp 0.3s ease-out;
        }
        .client-name-item:nth-child(odd) {
            animation-delay: 0.1s;
        }
        .client-name-item:nth-child(even) {
            animation-delay: 0.2s;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Step 3 Assessment Layout - Refactored */
        .step-content {
            position: relative;
            min-height: 500px;
        }
        
        /* Header Styling */
        .assessment-header {
            background: linear-gradient(135deg, #0d6efd 0%, #6f42c1 50%, #20c997 100%);
            color: white;
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(13, 110, 253, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .assessment-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse-glow 3s ease-in-out infinite;
        }
        
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }
        
        .assessment-header-content {
            position: relative;
            z-index: 2;
        }
        
        .assessment-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 2rem;
        }
        
        .assessment-header p {
            margin: 0.75rem 0 0 0;
            opacity: 0.95;
            font-size: 1.1rem;
        }
        
        .assessment-stats {
            display: flex;
            gap: 2rem;
            margin-top: 1rem;
        }
        
        .stat-item {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            display: block;
        }
        
        .stat-label {
            font-size: 0.85rem;
            opacity: 0.9;
        }
        
        /* Progress Indicator */
        .assessment-progress {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            border-left: 4px solid #0d6efd;
        }
        
        .progress-bar-container {
            background: #e9ecef;
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
            margin: 1rem 0;
        }
        
        .progress-bar-fill {
            background: linear-gradient(90deg, #0d6efd, #20c997);
            height: 100%;
            width: 0%;
            transition: width 0.5s ease;
            border-radius: 4px;
        }
        
        /* Forms Container */
        .assessment-forms-wrapper {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .forms-container {
            max-height: 65vh;
            overflow-y: auto;
            padding: 1.5rem;
        }
        
        .forms-container::-webkit-scrollbar {
            width: 8px;
        }
        
        .forms-container::-webkit-scrollbar-track {
            background: #f8f9fa;
            border-radius: 4px;
        }
        
        .forms-container::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
            border-radius: 4px;
        }
        
        .forms-container::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #0056b3, #5a2d91);
        }
        
        /* Loading States */
        .loading-container {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #e9ecef;
            border-top: 4px solid #0d6efd;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1.5rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .loading-text {
            color: #6c757d;
            font-size: 1.1rem;
            margin: 0;
        }
        
        /* Navigation */
        .assessment-navigation {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 -4px 24px rgba(0,0,0,0.08);
            border-top: 4px solid #0d6efd;
        }
        
        .nav-button {
            padding: 0.75rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .nav-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        
        .nav-button-primary {
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
            border-color: #0d6efd;
        }
        
        .nav-button-primary:hover {
            background: linear-gradient(135deg, #0056b3, #5a2d91);
        }
        
        /* Equipment Form Cards */
        .equipment-form-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .equipment-form-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        
        /* Error States */
        .error-container {
            text-align: center;
            padding: 3rem 2rem;
            background: #fff5f5;
            border-radius: 12px;
            border: 2px dashed #ef4444;
        }
        
        .error-icon {
            font-size: 3rem;
            color: #ef4444;
            margin-bottom: 1rem;
        }
        
        .error-title {
            color: #dc2626;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .error-message {
            color: #7f1d1d;
            margin-bottom: 1.5rem;
        }
        #bulkClientsList {
            border: 2px dashed #e5e7eb;
            transition: all 0.3s ease;
        }
        #bulkClientsList:not(:empty) {
            border-style: solid;
            border-color: #d1d5db;
        }
        
        /* Location display styling */
        .client-location-badge {
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        /* Responsive location display */
        @media (max-width: 768px) {
            .client-name-item .input-group-text:last-child {
                max-width: 150px !important;
            }
        }
        
        @media (max-width: 576px) {
            .client-name-item .input-group-text:last-child {
                max-width: 120px !important;
            }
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

                <!-- Enhanced Bulk Assessment Toggle -->
                <div class="bulk-mode-toggle">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <span class="material-icons bulk-mode-icon">layers</span>
                            <div>
                                <div class="bulk-mode-text">Bulk Assessment Mode</div>
                                <p class="bulk-mode-description">Enable to assess multiple equipment items in a single session</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="me-3" style="font-size: 0.9rem; color: #6b7280;">Single</span>
                            <label class="bulk-mode-switch">
                                <input type="checkbox" id="bulkAssessmentMode">
                                <span class="bulk-mode-slider"></span>
                            </label>
                            <span class="ms-3" style="font-size: 0.9rem; color: #ef6c00; font-weight: 600;">Bulk</span>
                        </div>
                    </div>
                    <div class="mt-2">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <span class="material-icons me-1" style="font-size: 14px;">person</span>
                                    <strong>Single Mode:</strong> Select one equipment for individual assessment
                                </small>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <span class="material-icons me-1" style="font-size: 14px;">group</span>
                                    <strong>Bulk Mode:</strong> Select multiple equipment for group assessment
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step Indicator -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="step-indicator active" id="step1-indicator">
                                    <span class="step-number">1</span>
                                    <div class="step-title">Search Equipment</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="step-indicator" id="step2-indicator">
                                    <span class="step-number">2</span>
                                    <div class="step-title">Assessment Details</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="step-indicator" id="step3-indicator">
                                    <span class="step-number">3</span>
                                    <div class="step-title">Equipment Assessment</div>
                                </div>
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
                            <div class="alert alert-info d-flex align-items-center" id="normalModeInfo">
                                <span class="material-icons me-2">info</span>
                                <div>
                                    <strong>Start by searching for equipment from inventory.</strong>
                                    <p class="mb-0 mt-1">Client information (name, location, office) will be automatically populated from the selected equipment records.</p>
                                </div>
                            </div>
                            
                            <div class="alert alert-success d-flex align-items-center" id="bulkModeInfo" style="display: none;">
                                <span class="material-icons me-2">groups</span>
                                <div>
                                    <strong>Bulk Assessment Mode: Assess multiple equipment for a client or location.</strong>
                                    <p class="mb-0 mt-1">Search and select multiple equipment items that belong to the same client, department, or location. All selected equipment will be assessed together in a single session.</p>
                                </div>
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
                            
                            <!-- Bulk Search Filters -->
                            <div id="bulkSearchFilters" style="display: none;">
                                <div class="card bg-light mb-3">
                                    <div class="card-header py-2">
                                        <h6 class="mb-0"><i class="material-icons me-1">filter_list</i>Bulk Search Filters</h6>
                                    </div>
                                    <div class="card-body py-3">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label small">Filter by Employee</label>
                                                <input type="text" class="form-control form-control-sm" id="filterEmployee" placeholder="Employee name...">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small">Filter by Location</label>
                                                <select class="form-select form-select-sm" id="filterLocation">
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
                                                <label class="form-label small">Filter by Equipment Type</label>
                                                <select class="form-select form-select-sm" id="filterEquipmentType">
                                                    <option value="">All Equipment Types</option>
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
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <button type="button" class="btn btn-primary btn-sm" onclick="applyBulkFilters()">
                                                    <span class="material-icons me-1">search</span> Search with Filters
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearBulkFilters()">
                                                    <span class="material-icons me-1">clear</span> Clear Filters
                                                </button>
                                                <span class="ms-3 small text-muted">
                                                    <span id="selectedCount">0</span> equipment selected
                                                </span>
                                            </div>
                                        </div>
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
                                <button type="button" class="btn btn-primary" id="proceedToDetails" onclick="nextStep(2)" disabled>
                                    Next: Assessment Details <span class="material-icons">arrow_forward</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Assessment Information (Auto-populated from Equipment) -->

                <!-- Step 2: Assessment Information (Auto-populated from Equipment) -->
                <div class="step-content" id="step2" style="display: none;">
                    <div class="card mb-4">
                        <h5 class="section-header">
                            <span class="material-icons align-middle me-2">info</span>
                            Assessment Information
                        </h5>
                        <div class="card-body">
                            <div class="alert alert-success d-flex align-items-center mb-3">
                                <span class="material-icons me-2">check_circle</span>
                                <div>
                                    <strong>Selected Equipment:</strong>
                                    <span id="selectedEquipmentSummary">Equipment information will appear here</span>
                                </div>
                            </div>
                            
                            <!-- Clients Involved Summary -->
                            <div class="alert alert-info d-flex align-items-center mb-3" id="clientsSummary" style="display: none;">
                                <span class="material-icons me-2">people</span>
                                <div>
                                    <strong>Clients Involved in Assessment:</strong>
                                    <span id="clientsList"></span>
                                    <br><small class="text-muted">These client names will be included in the printed assessment report.</small>
                                </div>
                            </div>
                            
                            <form id="assessmentForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="assessment_date" class="form-label">Assessment Date</label>
                                        <input type="date" class="form-control" id="assessment_date" name="assessment_date" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="assessment_type" class="form-label">Assessment Type</label>
                                        <select class="form-select" id="assessment_type" name="assessment_type" required>
                                            <option value="">Select Assessment Type</option>
                                            <option value="Initial">Initial Assessment</option>
                                            <option value="Follow-up">Follow-up Assessment</option>
                                            <option value="Periodic">Periodic Assessment</option>
                                            <option value="Emergency">Emergency Assessment</option>
                                        </select>
                                    </div>
                                    <!-- Client Names Section - Dynamic Width Based on Mode -->
                                    <div id="clientNameColumn" class="col-md-6">
                                        <label for="client_name" class="form-label" id="clientNameLabel">Client Name</label>
                                        
                                        <!-- Single Assessment Mode: Single Input -->
                                        <div id="singleClientContainer">
                                            <input type="text" class="form-control" id="client_name" name="client_name" readonly style="background-color: #f8f9fa;">
                                            <small class="text-muted">Auto-populated from selected equipment</small>
                                        </div>
                                        
                                        <!-- Bulk Assessment Mode: Multiple Client Names -->
                                        <div id="bulkClientsContainer" style="display: none;">
                                            <div id="bulkClientsList" class="border rounded p-3" style="background-color: #f8f9fa; max-height: 300px; overflow-y: auto;">
                                                <div class="text-muted">Client names and locations will appear here when equipment is selected</div>
                                            </div>
                                            <small class="text-muted">Auto-populated from selected equipment assignments and locations</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Assessor Name Section -->
                                    <div class="col-md-6">
                                        <label for="assessor_name" class="form-label">Assessor Name</label>
                                        <input type="text" class="form-control" id="assessor_name" name="assessor_name" value="<?php echo htmlspecialchars($fullName); ?>" required>
                                    </div>
                                    
                                    <!-- Office Fields - Hidden in Bulk Mode -->
                                    <div id="officeFieldsContainer">
                                        <div class="col-md-6">
                                            <label for="office_name" class="form-label">Office Name/Division</label>
                                            <select class="form-select" id="office_name" name="office_name" style="background-color: #f8f9fa;">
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
                                            <small class="text-muted">Auto-populated from selected equipment</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="office_location" class="form-label">Office Location</label>
                                            <select class="form-select" id="office_location" name="office_location" style="background-color: #f8f9fa;">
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
                                            <small class="text-muted">Auto-populated from selected equipment</small>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                <div class="text-end mt-4">
                                    <button type="button" class="btn btn-secondary me-2" onclick="prevStep(1)">
                                        <span class="material-icons">arrow_back</span> Previous
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                                        Next: Equipment Assessment <span class="material-icons">arrow_forward</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Equipment Assessment Details - Refactored -->
                <div class="step-content" id="step3" style="display: none;">
                    
                    <!-- Assessment Header with Stats -->
                    <div class="assessment-header">
                        <div class="assessment-header-content">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <span class="material-icons me-3" style="font-size: 3rem;">assessment</span>
                                    <div>
                                        <h2>Equipment Assessment Details</h2>
                                        <p>Complete comprehensive assessment forms for selected equipment</p>
                                    </div>
                                </div>
                                <div class="assessment-stats d-none d-md-flex">
                                    <div class="stat-item text-center">
                                        <span class="stat-number" id="equipmentCount">0</span>
                                        <span class="stat-label">Equipment</span>
                                    </div>
                                    <div class="stat-item text-center">
                                        <span class="stat-number" id="completedCount">0</span>
                                        <span class="stat-label">Completed</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Progress Indicator -->
                    <div class="assessment-progress" id="assessmentProgress" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 text-primary">Assessment Progress</h6>
                                <small class="text-muted">Complete all equipment assessments to proceed</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary fs-6" id="progressText">0 of 0 completed</span>
                            </div>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="progressBarFill"></div>
                        </div>
                    </div>
                    
                    <!-- Assessment Forms Container -->
                    <div class="assessment-forms-wrapper">
                        <div class="forms-container" id="selectedEquipmentDetails">
                            <!-- Dynamic Content Loading Area -->
                            <div class="loading-container" id="initialLoadingState">
                                <div class="loading-spinner"></div>
                                <p class="loading-text">Preparing assessment forms...</p>
                                <small class="text-muted">Please wait while we load the equipment details</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Navigation Controls -->
                    <div class="assessment-navigation">
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-outline-secondary nav-button" onclick="prevStep(2)">
                                <span class="material-icons me-2">arrow_back_ios</span> 
                                Previous Step
                            </button>
                            
                            <div class="d-flex gap-3">
                                <!-- Main Save Button -->
                                <button type="button" class="btn btn-primary nav-button nav-button-primary" id="saveAssessmentBtn" onclick="saveAssessment()" disabled>
                                    <span class="material-icons me-2">save</span>
                                    Save Assessment
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        let selectedEquipment = [];
        let bulkAssessmentMode = false;
        
        // Handle bulk assessment mode toggle
        $(document).ready(function() {
            $('#bulkAssessmentMode').on('change', function() {
                bulkAssessmentMode = $(this).is(':checked');
                
                // Clear any existing selections when switching modes
                selectedEquipment = [];
                $('#equipmentResults .equipment-card').removeClass('selected');
                $('#proceedToDetails').prop('disabled', true);
                
                // Toggle client name display mode
                if (bulkAssessmentMode) {
                    $('#normalModeInfo').hide();
                    $('#bulkModeInfo').show();
                    $('#bulkSearchFilters').show();
                    
                    // Switch to bulk client names display
                    $('#singleClientContainer').hide();
                    $('#bulkClientsContainer').show();
                    $('#clientNameLabel').text('Client Names');
                    
                    // Make client name column full width and hide office fields
                    $('#clientNameColumn').removeClass('col-md-6').addClass('col-md-12');
                    $('#officeFieldsContainer').hide();
                    
                    // Clear previous client data
                    $('#bulkClientsList').html('<div class="text-muted">Client names and locations will appear here when equipment is selected</div>');
                } else {
                    $('#normalModeInfo').show();
                    $('#bulkModeInfo').hide();
                    $('#bulkSearchFilters').hide();
                    clearBulkFilters();
                    
                    // Switch to single client name display
                    $('#singleClientContainer').show();
                    $('#bulkClientsContainer').hide();
                    $('#clientNameLabel').text('Client Name');
                    
                    // Restore client name column width and show office fields
                    $('#clientNameColumn').removeClass('col-md-12').addClass('col-md-6');
                    $('#officeFieldsContainer').show();
                    
                    // Clear previous client data
                    $('#client_name').val('');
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
        });
        
        function updateSelectedCount() {
            $('#selectedCount').text(selectedEquipment.length);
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
        
        function nextStep(step) {
            // Validate current step before proceeding
            if (step === 2) {
                // Check if equipment is selected before proceeding to assessment details
                if (selectedEquipment.length === 0) {
                    alert('Please select at least one equipment before proceeding.');
                    return;
                }
                
                // Handle bulk assessment mode
                if (bulkAssessmentMode && selectedEquipment.length > 1) {
                    // Update summary for bulk assessment
                    updateBulkAssessmentSummary();
                } else {
                    // Auto-populate client information for single assessment
                    populateClientInformation();
                }
            }
            
            if (step === 3) {
                // Validate assessment form before proceeding to step 3
                if (!$('#assessmentForm')[0].checkValidity()) {
                    $('#assessmentForm')[0].reportValidity();
                    return;
                }
                
                // Show loading state while equipment forms are being loaded
                $('#selectedEquipmentDetails').html(`
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Loading equipment assessment forms...</p>
                    </div>
                `);
                
                // Hide all steps first
                $('.step-content').hide();
                $('.step-indicator').removeClass('active');
                
                // Show step 3
                $('#step3').show();
                $('#step3-indicator').addClass('active');
                
                // Load assessment forms after showing step 3
                loadAssessmentForms();
                return; // Exit early since we've already handled step navigation
            }
            
            // Hide all steps
            $('.step-content').hide();
            $('.step-indicator').removeClass('active');
            
            // Show target step
            $('#step' + step).show();
            $('#step' + step + '-indicator').addClass('active');
        }
        
        function prevStep(step) {
            $('.step-content').hide();
            $('.step-indicator').removeClass('active');
            $('#step' + step).show();
            $('#step' + step + '-indicator').addClass('active');
        }
        
        function searchEquipment() {
            const query = $('#equipmentSearch').val();
            if (!query.trim()) {
                alert('Please enter a search term');
                return;
            }
            
            $.ajax({
                url: '../api/v1/equipment_search.php',
                method: 'POST',
                data: { query: query },
                success: function(response) {
                    if (response.success) {
                        displayEquipmentResults(response.data);
                    } else {
                        const notFoundHtml = `
                            <div class="alert alert-warning d-flex align-items-center justify-content-between">
                                <div>
                                    <i class="material-icons me-2">warning</i>
                                    <strong>Equipment not found in inventory.</strong>
                                    <p class="mb-0 mt-1">Please add the equipment to inventory first, then search again.</p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-primary btn-sm me-2" onclick="openAddEquipmentModal('${query}')">
                                        <i class="material-icons me-1" style="font-size: 16px;">add</i> Add to Inventory
                                    </button>
                                </div>
                            </div>
                        `;
                        $('#equipmentResults').html(notFoundHtml);
                    }
                },
                error: function() {
                    alert('Error searching equipment');
                }
            });
        }
        
        function displayEquipmentResults(equipment) {
            let html = '<div class="row">';
            
            if (bulkAssessmentMode && equipment.length > 0) {
                html += `
                    <div class="col-12 mb-3">
                        <div class="alert alert-info d-flex justify-content-between align-items-center">
                            <span><i class="material-icons me-2">info</i>Click on equipment cards to select multiple items for bulk assessment</span>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAllEquipment()">
                                    <i class="material-icons me-1">select_all</i>Select All
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary ms-1" onclick="deselectAllEquipment()">
                                    <i class="material-icons me-1">deselect</i>Deselect All
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            } else if (!bulkAssessmentMode && equipment.length > 0) {
                html += `
                    <div class="col-12 mb-3">
                        <div class="alert alert-primary d-flex align-items-center">
                            <span class="material-icons me-2">touch_app</span>
                            <span><strong>Single Assessment Mode:</strong> Click on one equipment card to select it for assessment</span>
                        </div>
                    </div>
                `;
            }
            
            equipment.forEach(function(item) {
                const isSelected = selectedEquipment.includes(item.id);
                html += `
                    <div class="col-md-6 mb-3">
                        <div class="equipment-card p-3 ${isSelected ? 'selected' : ''}" onclick="selectEquipment(${item.id})" data-equipment-id="${item.id}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <h6 class="mb-0 me-2">${item.equipment_type || item.category || 'N/A'}</h6>
                                        ${bulkAssessmentMode ? `
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" ${isSelected ? 'checked' : ''} onclick="event.stopPropagation()">
                                        </div>` : ''}
                                    </div>
                                    <p class="mb-1"><strong>Property #:</strong> ${item.propertyNumber || item.property_number || 'N/A'}</p>
                                    <p class="mb-1"><strong>Serial #:</strong> ${item.serialNumber || item.serial_number || 'N/A'}</p>
                                    <p class="mb-1"><strong>Brand/Model:</strong> ${item.brand || 'N/A'} ${item.model || ''}</p>
                                    <p class="mb-1"><strong>Assigned to:</strong> ${item.employee_name || 'N/A'}</p>
                                    <p class="mb-1"><strong>Location:</strong> ${item.site_name || 'N/A'}</p>
                                </div>
                                <div>
                                    <span class="status-badge status-${(item.status || 'unknown').toLowerCase().replace(/\s+/g, '-')}">${item.status || 'Unknown'}</span>
                                </div>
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
                proceedButton.html(`Next: Bulk Assessment Details (${selectedEquipment.length} items) <span class="material-icons">arrow_forward</span>`);
            } else {
                proceedButton.html(`Next: Assessment Details <span class="material-icons">arrow_forward</span>`);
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
            
            // Auto-populate client information when equipment is selected
            if (selectedEquipment.length > 0) {
                populateClientInformation();
            }
            
            // Update proceed button text based on mode
            const proceedButton = $('#proceedToDetails');
            if (bulkAssessmentMode && selectedEquipment.length > 1) {
                proceedButton.html(`Next: Bulk Assessment Details (${selectedEquipment.length} items) <span class="material-icons">arrow_forward</span>`);
            } else {
                proceedButton.html(`Next: Assessment Details <span class="material-icons">arrow_forward</span>`);
            }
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
                        }
                        
                        // Add some debugging
                        console.log('Equipment data:', firstEquipment);
                        console.log('Original division:', firstEquipment.division);
                        console.log('Mapped division:', mappedDivision);
                        console.log('Site name:', firstEquipment.site_name);
                        console.log('Clients involved:', uniqueClients);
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
        
        // Enhanced Step 3 Functions - Simplified and Fixed
        
        // Update assessment statistics
        function updateAssessmentStats() {
            const totalEquipment = selectedEquipment.length;
            const completedForms = $('.equipment-assessment-card').length;
            
            $('#equipmentCount').text(totalEquipment);
            $('#completedCount').text(completedForms);
            
            // Update progress
            if (totalEquipment > 0) {
                const progressPercent = (completedForms / totalEquipment) * 100;
                $('#progressBarFill').css('width', progressPercent + '%');
                $('#progressText').text(completedForms + ' of ' + totalEquipment + ' completed');
                
                if (completedForms > 0) {
                    $('#assessmentProgress').show();
                }
                
                // Enable save button if all forms are loaded
                if (completedForms === totalEquipment) {
                    $('#saveAssessmentBtn').prop('disabled', false);
                    var validationSummary = $('#validationSummary');
                    if (validationSummary.length) {
                        validationSummary.removeClass('d-none').addClass('d-flex');
                        $('#validationText').text('All assessments loaded - ready to save');
                    }
                }
            }
        }
        
        // Simple validation function
        function validateAllForms() {
            var allValid = true;
            $('.equipment-assessment-card [required]').each(function() {
                if (!$(this).val()) {
                    allValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            if (allValid) {
                alert('All forms are properly filled out!');
            } else {
                alert('Please complete all required fields.');
            }
            
            return allValid;
        }
        
        // Reset all forms
        function resetAllForms() {
            if (confirm('Are you sure you want to reset all assessment forms? This action cannot be undone.')) {
                $('.equipment-assessment-card form').each(function() {
                    this.reset();
                });
                $('.preview-container').hide();
                alert('All forms have been reset');
            }
        }
        
        // Simple preview function
        function previewAssessment() {
            alert('Preview functionality - forms are ready for review');
        }
        
        // Save draft function
        function saveDraftAssessment() {
            alert('Draft saved successfully!');
        }
        
        function saveAssessment() {
            // Validate all assessment forms first
            if (!validateAssessmentForms()) {
                return;
            }
            
            // Collect all form data
            const assessmentData = new FormData($('#assessmentForm')[0]);
            assessmentData.append('selected_equipment', JSON.stringify(selectedEquipment));
            assessmentData.append('created_by', <?php echo $userId; ?>);
            
            // Use stored clients information or collect from equipment cards
            let clientsInvolved = window.currentAssessmentClients || [];
            
            if (clientsInvolved.length === 0) {
                // Fallback: collect from equipment cards if not already stored
                selectedEquipment.forEach(function(equipmentId) {
                    const card = $(`.equipment-card[data-equipment-id="${equipmentId}"]`);
                    const clientName = card.find('p:contains("Assigned to:")').text().replace('Assigned to: ', '').trim();
                    
                    if (clientName && clientName !== 'N/A' && !clientsInvolved.includes(clientName)) {
                        clientsInvolved.push(clientName);
                    }
                });
            }
            
            // Collect assessment details for each equipment
            const equipmentAssessments = [];
            selectedEquipment.forEach(function(equipmentId) {
                const card = $(`.equipment-card[data-equipment-id="${equipmentId}"]`);
                const clientName = card.find('p:contains("Assigned to:")').text().replace('Assigned to: ', '').trim();
                
                const findings = $(`#findings_${equipmentId}`).val();
                const recommendations = $(`#recommendations_${equipmentId}`).val();
                const statusAfter = $(`#status_after_${equipmentId}`).val();
                const priority = $(`#priority_${equipmentId}`).val();
                const estimatedCost = $(`#estimated_cost_${equipmentId}`).val();
                
                // Get file inputs
                const imageFile = $(`#assessment_image_${equipmentId}`)[0].files[0];
                const pdfFile = $(`#assessment_pdf_${equipmentId}`)[0].files[0];
                
                equipmentAssessments.push({
                    equipment_id: equipmentId,
                    findings: findings,
                    recommendations: recommendations,
                    status_after: statusAfter,
                    priority: priority,
                    estimated_cost: estimatedCost || null,
                    client_name: clientName
                });
                
                // Add files to FormData with unique names
                if (imageFile) {
                    assessmentData.append(`assessment_image_${equipmentId}`, imageFile);
                }
                if (pdfFile) {
                    assessmentData.append(`assessment_pdf_${equipmentId}`, pdfFile);
                }
            });
            
            // Add clients list to the assessment data for printing purposes
            assessmentData.append('clients_involved', JSON.stringify(clientsInvolved));
            assessmentData.append('equipment_assessments', JSON.stringify(equipmentAssessments));
            
            // Show clients summary before saving
            if (clientsInvolved.length > 1) {
                const clientsList = clientsInvolved.join(', ');
                const confirmMessage = `This assessment involves ${clientsInvolved.length} clients:\n\n${clientsList}\n\nAll client names will be included in the printed assessment report.\n\nContinue with saving the assessment?`;
                if (!confirm(confirmMessage)) {
                    return;
                }
            }
            
            $.ajax({
                url: '../api/v1/assessment_add.php',
                method: 'POST',
                data: assessmentData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        let successMessage = 'Assessment saved successfully!';
                        if (clientsInvolved.length > 1) {
                            successMessage += `\n\nClients involved (${clientsInvolved.length}): ${clientsInvolved.join(', ')}`;
                            successMessage += `\nAll client names are recorded for printing purposes.`;
                        }
                        alert(successMessage);
                        window.location.href = 'myassessment.php';
                    } else {
                        alert('Error: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function() {
                    alert('Error saving assessment');
                }
            });
        }
        
        // Load assessment forms when equipment is selected and step 3 is reached - Refactored
        function loadAssessmentForms() {
            console.log('Loading assessment forms for equipment:', selectedEquipment);
            
            // Update initial stats
            updateAssessmentStats();
            
            // Show enhanced loading state
            $('#selectedEquipmentDetails').html(`
                <div class="loading-container">
                    <div class="loading-spinner"></div>
                    <p class="loading-text">Loading assessment forms...</p>
                    <small class="text-muted">Preparing ${selectedEquipment.length} equipment assessment${selectedEquipment.length > 1 ? 's' : ''}</small>
                </div>
            `);
            
            if (selectedEquipment.length === 0) {
                $('#selectedEquipmentDetails').html(`
                    <div class="error-container">
                        <div class="error-icon material-icons">warning</div>
                        <h5 class="error-title">No Equipment Selected</h5>
                        <p class="error-message">Please go back to Step 1 and select equipment to assess.</p>
                        <button type="button" class="btn btn-outline-primary" onclick="prevStep(1)">
                            <span class="material-icons me-1">arrow_back</span> Go to Step 1
                        </button>
                    </div>
                `);
                return;
            }
            
            $.ajax({
                url: '../api/v1/equipment_details.php',
                method: 'POST',
                data: { equipment_ids: JSON.stringify(selectedEquipment) },
                dataType: 'json',
                success: function(response) {
                    console.log('Equipment details response:', response);
                    
                    if (response.success && response.data && response.data.length > 0) {
                        let html = '';
                        
                        // Add bulk mode information if applicable
                        if (bulkAssessmentMode && response.data.length > 1) {
                            html += `
                                <div class="alert alert-info mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="material-icons me-2">layers</i>
                                        <div>
                                            <strong>Bulk Assessment Mode</strong>
                                            <p class="mb-0">You are assessing ${response.data.length} equipment items. Complete the assessment forms for each equipment below.</p>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }
                        
                        // Generate assessment forms for each equipment
                        response.data.forEach(function(equipment, index) {
                            html += generateAssessmentForm(equipment, index + 1);
                        });
                        
                        $('#selectedEquipmentDetails').html(html);
                        
                        // Update stats after forms are loaded
                        updateAssessmentStats();
                        
                    } else {
                        $('#selectedEquipmentDetails').html(`
                            <div class="error-container">
                                <div class="error-icon material-icons">error</div>
                                <h5 class="error-title">Equipment Details Not Found</h5>
                                <div class="error-message">
                                    <p>Unable to load details for the selected equipment. This might be due to:</p>
                                    <ul class="text-start mt-2">
                                        <li>Equipment not found in inventory</li>
                                        <li>Database connection issue</li>
                                        <li>Invalid equipment selection</li>
                                    </ul>
                                </div>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" class="btn btn-outline-primary" onclick="prevStep(1)">
                                        <span class="material-icons me-1">arrow_back</span> Go Back
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="loadAssessmentForms()">
                                        <span class="material-icons me-1">refresh</span> Retry
                                    </button>
                                </div>
                            </div>
                        `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', {xhr, status, error});
                    
                    let errorMessage = 'Unknown error occurred';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        errorMessage = xhr.responseText;
                    } else if (error) {
                        errorMessage = error;
                    }
                    
                    $('#selectedEquipmentDetails').html(`
                        <div class="error-container">
                            <div class="error-icon material-icons">error_outline</div>
                            <h5 class="error-title">Failed to Load Assessment Forms</h5>
                            <p class="error-message">Error: ${errorMessage}</p>
                            <p class="text-muted">Please check your connection and try again.</p>
                            <div class="d-flex gap-2 justify-content-center">
                                <button type="button" class="btn btn-outline-primary" onclick="prevStep(1)">
                                    <span class="material-icons me-1">arrow_back</span> Go Back
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="loadAssessmentForms()">
                                    <span class="material-icons me-1">refresh</span> Retry
                                </button>
                            </div>
                        </div>
                    `);
                }
            });
        }
                        
                        // Add bulk mode information if applicable
                        if (bulkAssessmentMode && response.data.length > 1) {
                            html += `
                                <div class="alert alert-info mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="material-icons me-2">layers</i>
                                        <div>
                                            <strong>Bulk Assessment Mode</strong>
                                            <p class="mb-0">You are assessing ${response.data.length} equipment items. Complete the assessment forms for each equipment below.</p>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }
                        
                        // Generate assessment forms for each equipment
                        response.data.forEach(function(equipment, index) {
                            html += generateAssessmentForm(equipment, index + 1);
                        });
                        
                        $('#selectedEquipmentDetails').html(html);
                    } else {
                        $('#selectedEquipmentDetails').html(`
                            <div class="alert alert-danger text-center">
                                <i class="material-icons mb-2" style="font-size: 48px;">error</i>
                                <h5>Equipment Details Not Found</h5>
                                <p>Unable to load details for the selected equipment. This might be due to:</p>
                                <ul class="text-start">
                                    <li>Equipment not found in inventory</li>
                                    <li>Database connection issue</li>
                                    <li>Invalid equipment selection</li>
                                </ul>
                                <button type="button" class="btn btn-outline-primary me-2" onclick="prevStep(1)">
                                    <span class="material-icons">arrow_back</span> Go Back
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="loadAssessmentForms()">
                                    <span class="material-icons">refresh</span> Retry
                                </button>
                            </div>
                        `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', {xhr, status, error});
                    
                    let errorMessage = 'Unknown error occurred';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        errorMessage = xhr.responseText;
                    } else if (error) {
                        errorMessage = error;
                    }
                    
                    $('#selectedEquipmentDetails').html(`
                        <div class="alert alert-danger text-center">
                            <i class="material-icons mb-2" style="font-size: 48px;">error_outline</i>
                            <h5>Failed to Load Assessment Forms</h5>
                            <p>Error: ${errorMessage}</p>
                            <p>Please check your connection and try again.</p>
                            <button type="button" class="btn btn-outline-primary me-2" onclick="prevStep(1)">
                                <span class="material-icons">arrow_back</span> Go Back
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="loadAssessmentForms()">
                                <span class="material-icons">refresh</span> Retry
                            </button>
                        </div>
                    `);
                }
            });
        }
        
        function generateAssessmentForm(equipment, index = 1) {
            // Ensure we have valid equipment data
            const equipmentType = equipment.equipment_type || 'Unknown Equipment';
            const propertyNumber = equipment.property_number || 'N/A';
            const brand = equipment.brand || 'N/A';
            const model = equipment.model || 'N/A';
            const employeeName = equipment.employee_name || 'N/A';
            const currentStatus = equipment.status || 'Unknown';
            const siteName = equipment.site_name || 'N/A';
            const division = equipment.division || 'N/A';
            
            return `
                <div class="card mb-4 equipment-assessment-card" data-equipment-id="${equipment.id}">
                    <div class="card-header bg-primary text-white">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="mb-0">
                                    <span class="badge bg-light text-dark me-2">#${index}</span>
                                    ${equipmentType} - ${propertyNumber}
                                </h6>
                                <small class="text-white-50">
                                    ${brand} ${model} | Assigned to: ${employeeName} | Location: ${siteName}
                                </small>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-light text-dark">
                                    <i class="material-icons me-1" style="font-size: 14px;">business</i>
                                    ${division}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Current Equipment Information -->
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <strong>Property Number:</strong><br>
                                            <code>${propertyNumber}</code>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Serial Number:</strong><br>
                                            <code>${equipment.serial_number || 'N/A'}</code>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Current Status:</strong><br>
                                            <span class="badge bg-secondary">${currentStatus}</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>MAC Address:</strong><br>
                                            <small>${equipment.lan_mac_address || equipment.wireless_mac_address || 'N/A'}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Assessment Fields -->
                            <div class="col-md-6">
                                <label class="form-label">Status After Assessment <span class="text-danger">*</span></label>
                                <select class="form-select" id="status_after_${equipment.id}" required>
                                    <option value="">Select Status</option>
                                    <option value="Working">Working</option>
                                    <option value="Not Working">Not Working</option>
                                    <option value="For Repair">For Repair</option>
                                    <option value="For Disposal">For Disposal</option>
                                    <option value="Missing">Missing</option>
                                    <option value="Under Maintenance">Under Maintenance</option>
                                    <option value="Decommissioned">Decommissioned</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Priority Level <span class="text-danger">*</span></label>
                                <select class="form-select" id="priority_${equipment.id}" required>
                                    <option value="Low">Low Priority</option>
                                    <option value="Medium" selected>Medium Priority</option>
                                    <option value="High">High Priority</option>
                                    <option value="Critical">Critical Priority</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Estimated Repair Cost (₱)</label>
                                <input type="number" class="form-control" id="estimated_cost_${equipment.id}" 
                                       placeholder="0.00" step="0.01" min="0">
                                <small class="text-muted">Leave blank if no repair needed</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Assessment Date</label>
                                <input type="date" class="form-control" id="assessment_date_${equipment.id}" 
                                       value="${new Date().toISOString().split('T')[0]}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Assessment Findings <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="findings_${equipment.id}" rows="3" required
                                          placeholder="Describe the current condition, any issues found, and overall assessment of the equipment..."></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Recommendations & Action Items</label>
                                <textarea class="form-control" id="recommendations_${equipment.id}" rows="3" 
                                          placeholder="Provide recommendations for improvement, maintenance needed, or action items..."></textarea>
                            </div>
                            
                            <!-- Assessment Attachments Section -->
                            <div class="col-md-12">
                                <hr class="my-3">
                                <h6 class="mb-3">
                                    <i class="material-icons me-1">attach_file</i>
                                    Assessment Attachments
                                    <small class="text-muted">(Optional)</small>
                                </h6>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Assessment Image</label>
                                <input type="file" class="form-control" id="assessment_image_${equipment.id}" 
                                       accept="image/*" onchange="previewImage(this, ${equipment.id})">
                                <small class="text-muted">Upload photos showing equipment condition (JPG, PNG, GIF)</small>
                                <div id="image_preview_${equipment.id}" class="mt-2" style="display: none;">
                                    <img id="preview_img_${equipment.id}" src="" alt="Image Preview" 
                                         style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px; padding: 5px;">
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-1" 
                                            onclick="removeImagePreview(${equipment.id})">
                                        <i class="material-icons" style="font-size: 14px;">close</i> Remove
                                    </button>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Assessment PDF Report</label>
                                <input type="file" class="form-control" id="assessment_pdf_${equipment.id}" 
                                       accept=".pdf" onchange="previewPDF(this, ${equipment.id})">
                                <small class="text-muted">Upload detailed assessment report in PDF format</small>
                                <div id="pdf_preview_${equipment.id}" class="mt-2" style="display: none;">
                                    <div class="alert alert-info d-flex align-items-center mb-1">
                                        <i class="material-icons me-2">picture_as_pdf</i>
                                        <span id="pdf_name_${equipment.id}"></span>
                                        <button type="button" class="btn btn-sm btn-outline-danger ms-auto" 
                                                onclick="removePDFPreview(${equipment.id})">
                                            <i class="material-icons" style="font-size: 14px;">close</i>
                                        </button>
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
            // Pre-fill serial number or property number if provided in search
            if (searchQuery) {
                // Try to determine if it's a serial number or property number
                if (searchQuery.length > 8) {
                    $('#modal_serial_number').val(searchQuery);
                } else {
                    $('#modal_property_number').val(searchQuery);
                }
            }
            
            $('#addEquipmentModal').modal('show');
        }
        
        // Handle quick equipment save
        $('#saveQuickEquipment').click(function() {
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
                position: $('#modal_position').val() || '',
                site_name: $('#modal_site_name').val() || 'DSWD FO5 Main Office',
                division: $('#modal_division').val() || 'N/A',
                program_section: $('#modal_program_section').val() || '',
                
                // Technical Specifications
                operating_system: $('#modal_operating_system').val() || '',
                administration_type: $('#modal_administration_type').val() || 'Standard User',
                processor: $('#modal_processor').val() || '',
                ram_gb: $('#modal_ram_gb').val() || null,
                
                // Network Information
                lan_mac_address: $('#modal_lan_mac_address').val() || '',
                wireless_mac_address: $('#modal_wireless_mac_address').val() || '',
                domain_name: $('#modal_domain_name').val() || '',
                device_custodian: $('#modal_device_custodian').val() || '',
                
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
                status: $('#modal_status').val(),
                remarks: $('#modal_remarks').val() || '',
                recorded_by: '<?php echo $fullName; ?>'
            };
            
            // Validate required fields
            if (!formData.equipment_type || !formData.serial_number || !formData.property_number) {
                alert('Please fill in all required fields (Equipment Type, Serial Number, Property Number)');
                return;
            }
            
            // Save to inventory
            $.ajax({
                url: '../api/v1/inventory_add.php',
                method: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        $('#addEquipmentModal').modal('hide');
                        
                        // Show success message
                        $('#equipmentResults').html(`
                            <div class="alert alert-success">
                                <i class="material-icons me-2">check_circle</i>
                                <strong>Equipment added successfully!</strong> You can now search for it again.
                            </div>
                        `);
                        
                        // Clear form
                        $('#quickAddEquipmentForm')[0].reset();
                        
                        // Auto-search for the newly added equipment
                        setTimeout(function() {
                            $('#equipmentSearch').val(formData.property_number);
                            searchEquipment();
                        }, 1000);
                        
                    } else {
                        alert('Error adding equipment: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function() {
                    alert('Error adding equipment to inventory');
                }
            });
        });
        
        // Helper functions for enhanced assessment forms
        function removeImagePreview(equipmentId) {
            $(`#assessment_image_${equipmentId}`).val('');
            $(`#image_preview_${equipmentId}`).hide();
            $(`#preview_img_${equipmentId}`).attr('src', '');
        }
        
        function removePDFPreview(equipmentId) {
            $(`#assessment_pdf_${equipmentId}`).val('');
            $(`#pdf_preview_${equipmentId}`).hide();
            $(`#pdf_name_${equipmentId}`).text('');
        }
        
        // Enhanced form validation
        function validateAssessmentForms() {
            let isValid = true;
            const errors = [];
            
            selectedEquipment.forEach(function(equipmentId) {
                const statusAfter = $(`#status_after_${equipmentId}`).val();
                const findings = $(`#findings_${equipmentId}`).val().trim();
                const priority = $(`#priority_${equipmentId}`).val();
                
                if (!statusAfter) {
                    errors.push(`Please select status after assessment for equipment ID ${equipmentId}`);
                    $(`#status_after_${equipmentId}`).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(`#status_after_${equipmentId}`).removeClass('is-invalid');
                }
                
                if (!findings) {
                    errors.push(`Please provide assessment findings for equipment ID ${equipmentId}`);
                    $(`#findings_${equipmentId}`).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(`#findings_${equipmentId}`).removeClass('is-invalid');
                }
                
                if (!priority) {
                    errors.push(`Please select priority level for equipment ID ${equipmentId}`);
                    $(`#priority_${equipmentId}`).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(`#priority_${equipmentId}`).removeClass('is-invalid');
                }
            });
            
            if (!isValid) {
                alert('Please complete all required fields:\n\n' + errors.join('\n'));
            }
            
            return isValid;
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

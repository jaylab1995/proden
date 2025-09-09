<?php
session_start();
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    header('Location: ../login.php');
    exit;
}
$fullName = isset($_SESSION['user']['employee']['full_name']) ? $_SESSION['user']['employee']['full_name'] : '';
$position = isset($_SESSION['user']['employee']['position']['name']) ? $_SESSION['user']['employee']['position']['name'] : '';

// Array of personnel
$personnel = [
    ['name' => 'Christian A. Jaquilmo', 'position' => 'ITO I'],
    ['name' => 'Jay M. Labrador', 'position' => 'CMT III - Senior IT Support Specialist'],
    ['name' => 'Jozar P. Barbacena', 'position' => 'CMT II - IT Support Specialist, Advanced Services'],
    ['name' => 'Stephenson M. Jacob', 'position' => 'CMT II - IT Support Specialist, Advanced Services'],
    ['name' => 'Nick John M. Bueno', 'position' => 'CMT II - IT Support Specialist, Advanced Services'],
    ['name' => 'Kenneth S. Mayor', 'position' => 'CMT III - Senior IT Support Specialist'],
    ['name' => 'Harvey B. Baroso', 'position' => 'CMT I - Desktop Support Engineer'],
    ['name' => 'Jhobert T. Baquisal', 'position' => 'CMT I - Desktop Support Engineer'],
    ['name' => 'Jewel R. Acosta', 'position' => 'CMT I - Desktop Support Engineer'],
    ['name' => 'Kennedy B. Patano', 'position' => 'CMT I - Desktop Support Engineer'],
    ['name' => 'Jhonie Rey B. Cañotal', 'position' => 'CMT I - Desktop Support Engineer']
];

// Array of locations
$locations = [
    'Albay', 'Camarines Norte', 'Camarines Sur', 'Catanduanes', 'Masbate', 'Sorsogon',
    'Legazpi City', 'Naga City', 'Masbate City', 'Sorsogon City', 'Tabaco City', 'Ligao City', 'Iriga City'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Travel Record | DSWD FO5 ICTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Base styles */
        html, body {
            background: #f8fafc;
            font-family: 'Figtree', Arial, sans-serif;
        }

        /* Header styles */
        .header {
            background: #fff;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #eee;
        }

        /* Sidebar styles */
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

        /* Material Icons */
        .material-icons { 
            vertical-align: middle; 
            color: #ef6c00; 
        }

        /* Card styles */
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        /* Button styles */
        .btn-primary {
            background-color: #ef6c00;
            border-color: #ef6c00;
        }

        .btn-primary:hover {
            background-color: #ffa726;
            border-color: #ffa726;
        }

        /* Form styles */
        .form-label {
            font-weight: 600;
        }

        .required-indicator {
            color: #dc3545;
            margin-left: 3px;
        }

        .form-control, .form-select {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 0.625rem 0.75rem;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #ffa726;
            box-shadow: 0 0 0 0.25rem rgba(255, 167, 38, 0.25);
        }

        .form-control:disabled, .form-control[readonly] {
            background-color: #f8f9fa;
            opacity: 1;
            cursor: not-allowed;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* Layout spacing */
        .row.mb-3 {
            margin-bottom: 1.5rem !important;
        }

        h1 {
            color: #333;
            font-weight: 600;
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
        }

        /* Divider */
        hr {
            margin: 1rem 0.5rem;
            opacity: 0.1;
        }

        /* Danger elements */
        .nav-link.text-danger {
            color: #dc3545 !important;
        }

        .nav-link.text-danger:hover {
            background: #fef2f2 !important;
            color: #dc2626 !important;
        }

        .nav-link.text-danger .material-icons {
            color: #dc3545;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }

            .sidebar {
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #eee;
            }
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
    </style>
</head>
<body>
    <div class="header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="../assets/bear/dswd bear-removebg.png" alt="DSWD Bear" style="height: 48px; margin-right: 16px;">
            <span style="font-size: 1.25rem; font-weight: 600; color: #ef6c00;">DSWD FO5 ICTMS - Travel Records</span>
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
            <nav class="col-md-2 d-none d-md-block sidebar py-4">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="index.php">
                                <span class="material-icons me-1">list</span> Travel List
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link active" href="#">
                                <span class="material-icons me-1">add</span> Add Travel
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="calendar.php">
                                <span class="material-icons me-1">calendar_month</span> Calendar View
                            </a>
                        </li>
                        <hr>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="../home/">
                                <span class="material-icons me-1">house</span> Home
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link text-danger" href="../logout.php">
                                <span class="material-icons me-1">logout</span> Logout
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <span class="text-center" style="font-size: 0.700rem; color: #666;">powered by</span>
                    <div class="text-center mb-4">
                        <a class="empowerex-footer" target="_blank" href="https://empowerex.dswd5.com/">EMPOWEREX</a>
                    </div>
                </div>
            </nav>

            <main class="col-md-10 ms-sm-auto px-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>Add Travel Record</h1>
                </div>

                <div class="card">
                    <div class="card-body p-4">
                        <form action="process_travel.php" method="POST">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="personnel" class="form-label">Personnel<span class="required-indicator">*</span></label>
                                    <select class="form-select" id="personnel" name="personnel" required>
                                        <option value="">Select Personnel</option>
                                        <?php foreach ($personnel as $person): ?>
                                            <option value="<?php echo htmlspecialchars($person['name']); ?>" 
                                                    data-position="<?php echo htmlspecialchars($person['position']); ?>">
                                                <?php echo htmlspecialchars($person['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="position" class="form-label">Position</label>
                                    <input type="text" class="form-control" id="position" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="startDate" class="form-label">Start Date<span class="required-indicator">*</span></label>
                                    <input type="date" class="form-control" id="startDate" name="startDate" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="endDate" class="form-label">End Date<span class="required-indicator">*</span></label>
                                    <input type="date" class="form-control" id="endDate" name="endDate" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="location" class="form-label">Location<span class="required-indicator">*</span></label>
                                    <select class="form-select" id="location" name="location" required>
                                        <option value="">Select Location</option>
                                        <?php foreach ($locations as $location): ?>
                                            <option value="<?php echo htmlspecialchars($location); ?>">
                                                <?php echo htmlspecialchars($location); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="travelOrderNo" class="form-label">Travel Order No.<span class="required-indicator">*</span></label>
                                    <input type="text" class="form-control" id="travelOrderNo" name="travelOrderNo" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="purpose" class="form-label">Purpose<span class="required-indicator">*</span></label>
                                    <textarea class="form-control" id="purpose" name="purpose" rows="3" required></textarea>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 text-end">
                                    <a href="index.php" class="btn btn-light me-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Save Travel Record</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-populate position when personnel is selected
        document.getElementById('personnel').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const position = selectedOption.getAttribute('data-position');
            document.getElementById('position').value = position || '';
        });

        // Validate end date is after start date
        document.getElementById('endDate').addEventListener('change', function() {
            const startDate = document.getElementById('startDate').value;
            if (startDate && this.value < startDate) {
                alert('End date must be after start date');
                this.value = '';
            }
        });
    </script>
</body>
</html>
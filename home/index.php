<?php   
// Session configuration (MUST be before session_start())
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

session_start();
require_once __DIR__ . '/../config.php';
//print_r($_SESSION);
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    header('Location: ../login.php');
    exit;
}
$fullName = isset($_SESSION['user']['employee']['full_name']) ? $_SESSION['user']['employee']['full_name'] : '';
$designation = isset($_SESSION['user']['employee']['position']['name']) ? $_SESSION['user']['employee']['position']['name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DSWD FO5 ICTMS Productivity Enablement Team</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Icons CDN -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Figtree Font -->
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&display=swap" rel="stylesheet">
    <style>
        html, body {
            background: #f8fafc;
            font-family: 'Figtree', Arial, sans-serif;
        }
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .card-menu {
            transition: box-shadow 0.2s;
            cursor: pointer;
        }
        .card-menu:hover {
            box-shadow: 0 4px 24px rgba(239,108,0,0.10);
        }
        .material-icons.md-48 { font-size: 48px; color: #ef6c00; }
        .card-menu .material-icons.md-48 { color: #ef6c00; }
        .card-menu .material-icons.md-48.logout { color: #d32f2f; }
        .card-menu .material-icons.md-48:hover { color: #ffa726; }
        .btn-primary, .btn-outline-danger {
            font-weight: 600;
        }
        h3, h2, .form-label {
            color: #ef6c00;
            font-weight: 600;
        }
        .welcome {
            color: #ef6c00;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container main-content" style="margin-top: 10px;">
        <div class="text-center mb-5">
            <div class="d-flex justify-content-center align-items-center gap-3 mb-3">
                <img src="../assets/logo/dswdfo5.png" alt="DSWD Logo" style="height: 80px;">
                <img src="../assets/bear/dswd bear-removebg.png" alt="DSWD Bear" style="height: 80px;">
            </div>
            <?php if ($fullName): ?>
                <h3 class="mt-2 mb-2 welcome">Welcome, <?php echo htmlspecialchars($fullName); ?>!</h3>
                <?php if ($designation): ?>
                    <div class="mb-2" style="font-size: 1.1rem; color: #444; font-weight: 400;">
                        <?php echo htmlspecialchars($designation); ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            <h2 class="mt-3 mb-2">Regional Information and Communication Technology Management Section</h2>
            <h4 class="text-muted mb-0">Productivity Enablement Team</h4>
        </div>
        <div class="row justify-content-center g-4"  style="margin-top: 50px;">
            <div class="col-12 col-md-4">
                <a href="../itassess/add_assessment.php" class="text-decoration-none">
                    <div class="card card-menu text-center p-4 h-100">
                        <span class="material-icons md-48 mb-2">assessment</span>
                        <h5 class="mb-1">IT Assessment</h5>
                        <p class="text-muted small mb-0">Evaluate and assess IT resources and needs.</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-4">
                <a href="../inventory/index.php" class="text-decoration-none">
                    <div class="card card-menu text-center p-4 h-100">
                        <span class="material-icons md-48 mb-2">inventory_2</span>
                        <h5 class="mb-1">Inventory System</h5>
                        <p class="text-muted small mb-0">Manage and track ICT inventory items.</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-4">
                <a href="../travel/index.php" class="text-decoration-none">
                    <div class="card card-menu text-center p-4 h-100">
                        <span class="material-icons md-48 mb-2">flight_takeoff</span>
                        <h5 class="mb-1">Travel Records</h5>
                        <p class="text-muted small mb-0">Record and monitor travel orders efficiently.</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-4">
        <a href="../helpdesk/" class="text-decoration-none">
            <div class="card card-menu text-center p-4 h-100">
                <span class="material-icons md-48 mb-2">support_agent</span>
                <h5 class="mb-1">Helpdesk</h5>
                <p class="text-muted small mb-0">Track and manage IT support requests.</p>
            </div>
        </a>
    </div>
            <div class="col-12 col-md-4">
                <a href="../logout.php" class="text-decoration-none">
                    <div class="card card-menu text-center p-4 h-100">
                        <span class="material-icons md-48 mb-2 logout">logout</span>
                        <h5 class="mb-1" style="color: #d32f2f;">Logout</h5>
                        <p class="text-muted small mb-0">Sign out of the system.</p>
                    </div>
                </a>
            </div>
            <div class="row justify-content-center g-4" style="margin-top: 100px;">
   

</div>
        </div>
    </div>
    
    <!-- Debug Tools Link (Development Only) -->
    <div class="text-center mt-4 mb-3">
        <a href="../debug/" class="btn btn-outline-secondary btn-sm">
            <span class="material-icons">bug_report</span> Debug Tools
        </a>
    </div>
    
    <footer class="text-center text-muted py-3 small">
        &copy; <?php echo date('Y'); ?> DSWD FO5 ICTMS Productivity Enablement Team | Empowered by 
        <a class="empowerex-footer" target="_blank" href="http://https://empowerex.dswd5.com/">EMPOWEREX</a>
        <style>
            @font-face {
            font-family: 'Sulok';
            src: url('../assets/fonts/TD-Sulog.woff2') format('truetype');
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
            @keyframes shimmer {
            0% {
            background-position: 200% center;
            }
            100% {
            background-position: 0% center;
            }
        }
        </style>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


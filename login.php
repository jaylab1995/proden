<?php
// Session configuration (MUST be before session_start())
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

session_start();
require_once __DIR__ . '/config.php';

if (isset($_SESSION['access_token']) && !empty($_SESSION['access_token'])) {
    header('Location: home/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($email && $password) {
        $apiUrl = $API_BASE_URL . '/login';
        $payload = json_encode(['email' => $email, 'password' => $password]);
        
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpcode === 200) {
            $data = json_decode($response, true);
            // Store relevant data in session
            $_SESSION['user'] = $data['data'] ?? [];
            $_SESSION['access_token'] = $data['access_token'] ?? '';
            $_SESSION['refresh_token'] = $data['refresh_token'] ?? '';
            $_SESSION['token_type'] = $data['token_type'] ?? '';
            $_SESSION['expires_in'] = $data['expires_in'] ?? '';
            header('Location: home/');
            exit;
        } elseif ($httpcode === 401 || $httpcode === 403) {
            $error = 'Invalid credentials. Please try again.';
        } elseif ($httpcode === 422) {
            $error = 'Please fill in all required fields correctly.';
        } else {
            $error = 'An unexpected error occurred. Please try again later.';
        }
    } else {
        $error = 'Please enter your email and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | DSWD FO5 ICTMS</title>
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
        .login-card {
            max-width: 400px;
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.06);
        }
        .material-icons.md-48 { font-size: 48px; color: #ef6c00; }
        .btn-primary {
            background: #ef6c00;
            border-color: #ef6c00;
            font-weight: 600;
        }
        .btn-primary:hover, .btn-primary:focus {
            background: #ffa726;
            border-color: #ffa726;
        }
        .form-label {
            color: #ef6c00;
            font-weight: 600;
        }
        .alert-danger {
            border-color: #ef6c00;
            color: #fff;
            background: #ef6c00;
        }
    </style>
</head>
<body>
    <div class="container main-content" style="margin-top: 40px;">
        <div class="text-center mb-4">
            <div class="d-flex justify-content-center align-items-center gap-3 mb-3">
                <img src="assets/logo/dswdfo5.png" alt="DSWD Logo" style="height: 60px;">
                <img src="assets/bear/dswd bear-removebg.png" alt="DSWD Bear" style="height: 60px;">
            </div>
            <h2 class="mb-2" style="font-weight: 500; font-size: 1.2rem; color: #ef6c00;">Regional Information and Communication Technology Management Section</h2>
            <h5 class="text-muted mb-0" style="font-size: 1rem;">Productivity Enablement Team</h5>
        </div>
        <div class="card login-card p-4 mt-3">
            <form method="POST" autocomplete="off">
                <div class="mb-3 text-center">
                    <span class="material-icons md-48 mb-2">lock</span>
                    <h4 class="mb-0" style="color: #ef6c00; font-weight: 600;">Sign In</h4>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required maxlength="255" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
                <?php endif; ?>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
    <footer class="text-center text-muted py-3 small">
        &copy; <?php echo date('Y'); ?> DSWD FO5 ICTMS Productivity Enablement Team
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
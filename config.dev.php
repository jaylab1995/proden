<?php
// PRODEN Development Configuration
// Copy this to config.php on development server

$config = [
    // Database Configuration
    'db_host' => 'localhost',
    'db_name' => 'proden_development',
    'db_user' => 'dev_user',
    'db_pass' => 'dev_password',
    
    // Environment Settings
    'environment' => 'development',
    'debug_mode' => true,
    'error_reporting' => true,
    'display_errors' => true,
    
    // Security Settings (Relaxed for development)
    'session_secure' => false, // Allow HTTP in development
    'session_httponly' => true,
    'session_samesite' => 'Lax',
    'csrf_protection' => false, // Disabled for easier testing
    
    // Application Settings
    'base_url' => 'http://localhost/proden',
    'app_name' => 'PRODEN Development',
    'version' => '2.0.0-dev',
    
    // Logging (Verbose for development)
    'log_level' => 'debug',
    'log_file' => 'logs/development.log',
    'enable_audit_log' => true,
    
    // Performance (Disabled for development)
    'cache_enabled' => false,
    'cache_ttl' => 0,
    'compression_enabled' => false,
    
    // Email Settings (Use local testing)
    'smtp_host' => 'localhost',
    'smtp_port' => 1025, // MailHog or similar
    'smtp_user' => '',
    'smtp_pass' => '',
    'smtp_encryption' => 'none',
    
    // Development Tools
    'show_debug_toolbar' => true,
    'enable_profiler' => true,
    'sql_debug' => true,
    
    // Testing
    'test_mode' => false,
    'test_database' => 'proden_testing',
    
    // Backup Settings (Disabled in development)
    'backup_enabled' => false,
];

// Development Error Reporting
if ($config['debug_mode']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
}

// Development Headers (Less restrictive)
if ($config['environment'] === 'development') {
    header('X-Content-Type-Options: nosniff');
    // More permissive headers for development tools
}
?>

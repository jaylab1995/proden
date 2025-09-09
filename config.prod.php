<?php
// PRODEN Production Configuration
// Copy this to config.php on production server

$config = [
    // Database Configuration
    'db_host' => 'your-production-server.com',
    'db_name' => 'proden_production',
    'db_user' => 'prod_user',
    'db_pass' => 'your_secure_production_password',
    
    // Environment Settings
    'environment' => 'production',
    'debug_mode' => false,
    'error_reporting' => false,
    'display_errors' => false,
    
    // Security Settings
    'session_secure' => true,
    'session_httponly' => true,
    'session_samesite' => 'Strict',
    'csrf_protection' => true,
    
    // Application Settings
    'base_url' => 'https://proden.yourcompany.com',
    'app_name' => 'PRODEN Production',
    'version' => '2.0.0',
    
    // Logging
    'log_level' => 'error',
    'log_file' => '/var/log/proden/production.log',
    'enable_audit_log' => true,
    
    // Performance
    'cache_enabled' => true,
    'cache_ttl' => 3600,
    'compression_enabled' => true,
    
    // Email Settings (for notifications)
    'smtp_host' => 'smtp.yourcompany.com',
    'smtp_port' => 587,
    'smtp_user' => 'proden@yourcompany.com',
    'smtp_pass' => 'email_password',
    'smtp_encryption' => 'tls',
    
    // Backup Settings
    'backup_enabled' => true,
    'backup_schedule' => 'daily',
    'backup_retention' => 30, // days
];

// Production Security Headers
if ($config['environment'] === 'production') {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

// Error Reporting for Production
if (!$config['debug_mode']) {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', $config['log_file']);
}
?>

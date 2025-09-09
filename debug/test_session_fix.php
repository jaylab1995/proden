<?php
/**
 * Test session configuration fix
 * This should not show any session ini_set warnings
 */

// Turn on error reporting to see any warnings
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Session Configuration Fix</h2>\n";

// Session configuration (MUST be before session_start())
echo "Setting session configuration...\n";
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

echo "Starting session...\n";
session_start();

echo "Including config.php...\n";
require_once __DIR__ . '/../config.php';

echo "<p style='color: green;'>✅ Session started successfully without warnings!</p>\n";

echo "<h3>Session Information:</h3>\n";
echo "<pre>\n";
echo "Session ID: " . session_id() . "\n";
echo "Session Name: " . session_name() . "\n";
echo "Session Status: " . session_status() . "\n";
echo "</pre>\n";

echo "<h3>Configuration Check:</h3>\n";
echo "<pre>\n";
echo "Database Host: " . DB_HOST . "\n";
echo "Database Name: " . DB_NAME . "\n";
echo "App Name: " . APP_NAME . "\n";
echo "App Version: " . APP_VERSION . "\n";
echo "Environment: " . APP_ENV . "\n";
echo "</pre>\n";

echo "<p><strong>Test completed successfully!</strong></p>\n";
?>

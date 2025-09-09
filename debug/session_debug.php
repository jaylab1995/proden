<?php
// Debug session data
session_start();

echo "<h2>🔍 Session Debug Information</h2>";
echo "<h3>📋 Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>🔒 Authentication Status:</h3>";
echo "<ul>";
echo "<li>Access Token: " . (isset($_SESSION['access_token']) ? 'SET ✅' : 'NOT SET ❌') . "</li>";
echo "<li>User ID: " . (isset($_SESSION['user']['employee']['id']) ? $_SESSION['user']['employee']['id'] : 'NOT SET') . "</li>";
echo "<li>Full Name: " . (isset($_SESSION['user']['employee']['full_name']) ? $_SESSION['user']['employee']['full_name'] : 'NOT SET') . "</li>";
echo "<li>Position: " . (isset($_SESSION['user']['employee']['position']) ? $_SESSION['user']['employee']['position'] : 'NOT SET') . "</li>";
echo "</ul>";

if (!isset($_SESSION['access_token'])) {
    echo "<div style='background: #ffe6e6; padding: 10px; border-radius: 5px; margin: 10px 0;'>";
    echo "❌ <strong>No active session found!</strong><br>";
    echo "You need to log in first. <a href='../login.php'>Go to Login</a>";
    echo "</div>";
} else {
    echo "<div style='background: #e6ffe6; padding: 10px; border-radius: 5px; margin: 10px 0;'>";
    echo "✅ <strong>Session is active!</strong>";
    echo "</div>";
}

echo "<h3>🛠️ Fixes:</h3>";
echo "<ul>";
echo "<li>If no session: Log in properly through login.php</li>";
echo "<li>If session exists but missing user data: Check login.php session creation</li>";
echo "<li>If different session structure: Update myassessment.php variables</li>";
echo "</ul>";
?>

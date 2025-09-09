<?php
// Quick diagnostic for PRODEN system status
echo "<h2>🔍 PRODEN System Diagnostic</h2>";

echo "<h3>📁 File Structure Check:</h3>";
echo "<ul>";
echo "<li>Config file exists: " . (file_exists('config.php') ? '✅ YES' : '❌ NO') . "</li>";
echo "<li>API folder exists: " . (file_exists('api/v1/') ? '✅ YES' : '❌ NO') . "</li>";
echo "<li>Assessment API exists: " . (file_exists('api/v1/itassess_view.php') ? '✅ YES' : '❌ NO') . "</li>";
echo "</ul>";

echo "<h3>🔧 Configuration Check:</h3>";
if (file_exists('config.php')) {
    include 'config.php';
    echo "<ul>";
    echo "<li>Environment: " . ($config['environment'] ?? 'Not set') . "</li>";
    echo "<li>Debug mode: " . (($config['debug_mode'] ?? false) ? 'ON' : 'OFF') . "</li>";
    echo "<li>Database host: " . ($config['db_host'] ?? 'Not set') . "</li>";
    echo "<li>Database name: " . ($config['db_name'] ?? 'Not set') . "</li>";
    echo "</ul>";
} else {
    echo "<p>❌ No config.php found!</p>";
}

echo "<h3>🗄️ Database Connection Test:</h3>";
if (isset($config)) {
    try {
        // Use constants from config
        define('DB_HOST', $config['db_host']);
        define('DB_USER', $config['db_user']);
        define('DB_PASS', $config['db_pass']);
        define('DB_NAME', $config['db_name']);
        
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            echo "<p>❌ Database connection failed: " . $conn->connect_error . "</p>";
        } else {
            echo "<p>✅ Database connection successful!</p>";
            
            // Check if tables exist
            $tables = ['it_assessments', 'inventory_equipment'];
            foreach ($tables as $table) {
                $result = $conn->query("SHOW TABLES LIKE '$table'");
                if ($result && $result->num_rows > 0) {
                    echo "<p>✅ Table '$table' exists</p>";
                } else {
                    echo "<p>❌ Table '$table' missing</p>";
                }
            }
        }
        $conn->close();
    } catch (Exception $e) {
        echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>❌ No database config available</p>";
}

echo "<h3>🌐 API Test:</h3>";
echo "<p><a href='api/v1/itassess_view.php?user_id=1' target='_blank'>🔗 Test Assessment API</a></p>";

echo "<h3>📋 Quick Fixes:</h3>";
echo "<ul>";
echo "<li>If database fails: Update config.php with correct credentials</li>";
echo "<li>If tables missing: Run database setup scripts</li>";
echo "<li>If API fails: Check file permissions and paths</li>";
echo "</ul>";

echo "<hr>";
echo "<p><strong>Current branch:</strong> " . shell_exec('git branch --show-current') . "</p>";
echo "<p><strong>Time:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>

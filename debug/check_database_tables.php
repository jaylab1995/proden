<?php
/**
 * Check Database Tables and Structure
 */

require_once __DIR__ . '/../config.php';

echo "<h2>Database Tables Check</h2>\n";

try {
    // List all tables
    echo "<h3>All Tables in Database:</h3>\n";
    $tables = $pdo->query("SHOW TABLES");
    echo "<ul>\n";
    foreach ($tables->fetchAll(PDO::FETCH_COLUMN) as $table) {
        echo "<li>" . htmlspecialchars($table) . "</li>\n";
    }
    echo "</ul>\n";
    
    // Check if there are any assessment-related tables
    echo "<h3>Assessment and Inventory Related Tables:</h3>\n";
    $assessmentTables = $pdo->query("SHOW TABLES LIKE '%assessment%'");
    $inventoryTables = $pdo->query("SHOW TABLES LIKE '%inventory%'");
    $equipmentTables = $pdo->query("SHOW TABLES LIKE '%equipment%'");
    
    echo "<h4>Assessment Tables:</h4>\n";
    if ($assessmentTables->rowCount() > 0) {
        echo "<ul>\n";
        foreach ($assessmentTables->fetchAll(PDO::FETCH_COLUMN) as $table) {
            echo "<li>" . htmlspecialchars($table) . "</li>\n";
        }
        echo "</ul>\n";
    } else {
        echo "<p>No assessment tables found</p>\n";
    }
    
    echo "<h4>Inventory Tables:</h4>\n";
    if ($inventoryTables->rowCount() > 0) {
        echo "<ul>\n";
        foreach ($inventoryTables->fetchAll(PDO::FETCH_COLUMN) as $table) {
            echo "<li>" . htmlspecialchars($table) . "</li>\n";
        }
        echo "</ul>\n";
    } else {
        echo "<p>No inventory tables found</p>\n";
    }
    
    echo "<h4>Equipment Tables:</h4>\n";
    if ($equipmentTables->rowCount() > 0) {
        echo "<ul>\n";
        foreach ($equipmentTables->fetchAll(PDO::FETCH_COLUMN) as $table) {
            echo "<li>" . htmlspecialchars($table) . "</li>\n";
        }
        echo "</ul>\n";
    } else {
        echo "<p>No equipment tables found</p>\n";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>\n";
}
?>

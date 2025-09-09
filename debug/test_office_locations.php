<?php
/**
 * Test Database Connection and Office Locations
 */

require_once __DIR__ . '/../config.php';

echo "<h2>Database Connection and Office Locations Test</h2>\n";

try {
    // Test database connection
    echo "<h3>✅ Database Connection Test:</h3>\n";
    echo "<p>Connected to database: " . DB_NAME . "</p>\n";
    
    // Check if inventory_equipment table exists
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'inventory_equipment'");
    if ($tableCheck->rowCount() > 0) {
        echo "<p>✅ Table 'inventory_equipment' exists</p>\n";
        
        // Check table structure
        $structure = $pdo->query("DESCRIBE inventory_equipment");
        echo "<h4>Table Structure:</h4>\n<pre>\n";
        foreach ($structure->fetchAll() as $column) {
            echo $column['Field'] . " - " . $column['Type'] . "\n";
        }
        echo "</pre>\n";
        
        // Check if site_name column exists
        $siteNameCheck = $pdo->query("SHOW COLUMNS FROM inventory_equipment LIKE 'site_name'");
        if ($siteNameCheck->rowCount() > 0) {
            echo "<p>✅ Column 'site_name' exists</p>\n";
            
            // Get unique site names
            $locationQuery = "SELECT DISTINCT site_name 
                              FROM inventory_equipment 
                              WHERE site_name IS NOT NULL 
                              AND site_name != '' 
                              ORDER BY site_name ASC";
            
            $stmt = $pdo->prepare($locationQuery);
            $stmt->execute();
            $locations = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            echo "<h4>Office Locations Found:</h4>\n";
            if (count($locations) > 0) {
                echo "<ul>\n";
                foreach ($locations as $location) {
                    echo "<li>" . htmlspecialchars($location) . "</li>\n";
                }
                echo "</ul>\n";
                echo "<p><strong>Total locations: " . count($locations) . "</strong></p>\n";
            } else {
                echo "<p>❌ No office locations found in database</p>\n";
                echo "<p>This is why the API is failing!</p>\n";
            }
            
        } else {
            echo "<p>❌ Column 'site_name' does not exist</p>\n";
        }
        
    } else {
        echo "<p>❌ Table 'inventory_equipment' does not exist</p>\n";
    }
    
} catch (PDOException $e) {
    echo "<p>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</p>\n";
} catch (Exception $e) {
    echo "<p>❌ General error: " . htmlspecialchars($e->getMessage()) . "</p>\n";
}

echo "<p><strong>Test completed!</strong></p>\n";
?>

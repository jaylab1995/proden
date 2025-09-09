<?php
session_start();
$_SESSION['access_token'] = 'test'; // Mock session for testing

header('Content-Type: application/json');
require_once '../../config.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Test basic queries
    echo "Testing database structure...\n\n";
    
    // Check if tables exist
    $tables = ['it_assessments', 'it_assessment_equipment', 'inventory_equipment'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            echo "✅ Table $table exists with $count records\n";
        } catch (Exception $e) {
            echo "❌ Table $table error: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\nTesting simple history query...\n";
    
    // Test the simplest possible query
    $simpleQuery = "SELECT ia.id, ia.client_name, ia.assessment_date 
                   FROM it_assessments ia 
                   LIMIT 1";
    
    $stmt = $pdo->prepare($simpleQuery);
    $stmt->execute();
    $result = $stmt->fetch();
    
    if ($result) {
        echo "✅ Basic assessment query works\n";
        echo "Sample data: " . json_encode($result) . "\n";
    } else {
        echo "⚠️ No assessment data found\n";
    }
    
    echo "\nTesting equipment query...\n";
    
    // Test equipment query
    $equipQuery = "SELECT ie.id, ie.equipment_type, ie.property_number 
                  FROM inventory_equipment ie 
                  LIMIT 1";
    
    $stmt = $pdo->prepare($equipQuery);
    $stmt->execute();
    $result = $stmt->fetch();
    
    if ($result) {
        echo "✅ Equipment query works\n";
        echo "Sample data: " . json_encode($result) . "\n";
        
        // Test the join
        echo "\nTesting join query...\n";
        $joinQuery = "SELECT ia.id, ia.client_name, iae.assessment_findings
                     FROM it_assessment_equipment iae
                     JOIN it_assessments ia ON iae.assessment_id = ia.id
                     WHERE iae.inventory_equipment_id = ?
                     LIMIT 1";
        
        $stmt = $pdo->prepare($joinQuery);
        $stmt->execute([$result['id']]);
        $joinResult = $stmt->fetch();
        
        if ($joinResult) {
            echo "✅ Join query works\n";
            echo "Join result: " . json_encode($joinResult) . "\n";
        } else {
            echo "⚠️ No join results found for equipment ID " . $result['id'] . "\n";
        }
    } else {
        echo "⚠️ No equipment data found\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "File: " . $e->getFile() . "\n";
}
?>

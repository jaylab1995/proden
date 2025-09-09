<?php
session_start();
header('Content-Type: application/json');

require_once '../../config.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check what columns exist
    $stmt = $pdo->query('DESCRIBE it_assessment_equipment');
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Test a simple query first
    $testQuery = "SELECT 
        iae.id,
        iae.assessment_id,
        iae.inventory_equipment_id,
        iae.assessment_findings,
        iae.recommendations
        FROM it_assessment_equipment iae
        LIMIT 1";
    
    $stmt = $pdo->prepare($testQuery);
    $stmt->execute();
    $testResult = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'columns_available' => $columns,
        'test_query_result' => $testResult,
        'message' => 'Debug test successful'
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'line' => $e->getLine(),
        'message' => 'Debug test failed'
    ], JSON_PRETTY_PRINT);
}
?>

<?php
session_start();
require_once '../../config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    // Read and execute the assessment integration SQL file
    $sqlFile = '../../db/assessment_inventory_integration.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL file not found: $sqlFile");
    }
    
    $sql = file_get_contents($sqlFile);
    if ($sql === false) {
        throw new Exception("Could not read SQL file");
    }
    
    // Split SQL into individual statements and execute them
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $results = [];
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                $results[] = "✓ Executed: " . substr($statement, 0, 50) . "...";
            } catch (PDOException $e) {
                $results[] = "✗ Error: " . $e->getMessage() . " in: " . substr($statement, 0, 50) . "...";
            }
        }
    }
    
    // Check if tables were created successfully
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'it_assessments'")->rowCount();
    $equipmentTableCheck = $pdo->query("SHOW TABLES LIKE 'it_assessment_equipment'")->rowCount();
    
    if ($tableCheck > 0 && $equipmentTableCheck > 0) {
        // Check for sample data
        $assessmentCount = $pdo->query("SELECT COUNT(*) as count FROM it_assessments")->fetch()['count'];
        
        echo json_encode([
            'success' => true,
            'message' => 'Assessment tables created successfully',
            'tables_created' => ['it_assessments', 'it_assessment_equipment'],
            'sample_assessments' => $assessmentCount,
            'execution_log' => $results
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Table creation failed',
            'execution_log' => $results
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>

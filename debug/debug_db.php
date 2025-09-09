<?php
require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

try {
    // Test PDO connection
    $stmt = $pdo->query("SELECT 1");
    
    // Check if inventory_equipment table exists
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'inventory_equipment'");
    $tableExists = $tableCheck->rowCount() > 0;
    
    $response = [
        'pdo_connection' => 'success',
        'table_exists' => $tableExists
    ];
    
    if ($tableExists) {
        // Check table structure
        $columns = $pdo->query("DESCRIBE inventory_equipment")->fetchAll();
        $response['table_columns'] = array_column($columns, 'Field');
        
        // Check if there are any records
        $count = $pdo->query("SELECT COUNT(*) as count FROM inventory_equipment")->fetch();
        $response['record_count'] = $count['count'];
    } else {
        $response['message'] = 'Table does not exist. Please create it using the SQL script.';
    }
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

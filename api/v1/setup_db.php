<?php
require_once '../../config.php';

header('Content-Type: application/json');

try {
    // Read the SQL file
    $sqlFile = '../../db/inventory_equipment.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL file not found: $sqlFile");
    }
    
    $sql = file_get_contents($sqlFile);
    if ($sql === false) {
        throw new Exception("Could not read SQL file");
    }
    
    // Execute the SQL
    $pdo->exec($sql);
    
    // Check if table was created successfully
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'inventory_equipment'");
    if ($tableCheck->rowCount() > 0) {
        $count = $pdo->query("SELECT COUNT(*) as count FROM inventory_equipment")->fetch();
        echo json_encode([
            'success' => true,
            'message' => 'Database table created successfully',
            'records_inserted' => $count['count']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Table creation failed'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>

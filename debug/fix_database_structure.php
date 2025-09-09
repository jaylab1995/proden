<?php
require_once 'config.php';

try {
    // Check the current structure of it_assessments table
    $stmt = $pdo->query("DESCRIBE it_assessments");
    $columns = $stmt->fetchAll();
    
    echo "<h2>Current it_assessments Table Structure</h2>";
    echo "<pre>";
    foreach ($columns as $column) {
        echo $column['Field'] . " - " . $column['Type'] . " - " . $column['Null'] . " - " . $column['Default'] . "\n";
    }
    echo "</pre>";
    
    // Check if clients_involved column exists
    $hasClientsInvolved = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'clients_involved') {
            $hasClientsInvolved = true;
            break;
        }
    }
    
    if (!$hasClientsInvolved) {
        echo "<h3>Adding missing clients_involved column...</h3>";
        $alterQuery = "ALTER TABLE it_assessments ADD COLUMN clients_involved TEXT NULL";
        $pdo->exec($alterQuery);
        echo "<p>✅ clients_involved column added successfully!</p>";
    } else {
        echo "<p>✅ clients_involved column already exists!</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>

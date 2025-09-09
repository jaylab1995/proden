<?php
require_once '../config.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h3>it_assessment_equipment table structure:</h3>";
    $stmt = $pdo->query('DESCRIBE it_assessment_equipment');
    echo "<pre>";
    while ($row = $stmt->fetch()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
    echo "</pre>";
    
    echo "<h3>it_assessments table structure:</h3>";
    $stmt = $pdo->query('DESCRIBE it_assessments');
    echo "<pre>";
    while ($row = $stmt->fetch()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
    echo "</pre>";
    
    echo "<h3>Testing assessment_history query:</h3>";
    $historyQuery = "SELECT 
        ia.id as assessment_id,
        ia.assessment_date,
        ia.client_name,
        ia.office_name,
        ia.office_location,
        ia.assessor_name,
        ia.created_by,
        ia.created_at,
        iae.assessment_findings,
        iae.recommendations,
        iae.priority_level,
        iae.estimated_cost,
        iae.status as assessment_status,
        iae.assessment as assessment_type,
        iae.image_path,
        iae.pdf_path
        FROM it_assessment_equipment iae
        JOIN it_assessments ia ON iae.assessment_id = ia.id
        WHERE iae.inventory_equipment_id = 1
        ORDER BY ia.assessment_date DESC, ia.created_at DESC LIMIT 1";
    
    echo "<pre>Query: " . $historyQuery . "</pre>";
    
    try {
        $stmt = $pdo->prepare($historyQuery);
        $stmt->execute();
        echo "<p style='color: green;'>Query executed successfully!</p>";
        $result = $stmt->fetchAll();
        echo "<pre>Results: " . print_r($result, true) . "</pre>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>Query failed: " . $e->getMessage() . "</p>";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

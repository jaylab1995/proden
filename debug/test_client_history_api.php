<?php
require_once __DIR__ . '/../config.php';

echo "Testing Client History API...\n";
echo "============================\n\n";

// Simulate the API call
$client_name = 'Jake Labrador';
$user_id = 1; // Assuming user ID 1 exists

try {
    echo "Testing query for client: $client_name\n";
    echo "User ID: $user_id\n\n";
    
    $historyQuery = "SELECT 
        ia.id,
        ia.assessment_date,
        ia.assessment_type,
        ia.client_name,
        ia.office_name,
        ia.office_location,
        ia.assessor_name,
        ia.created_by,
        ia.created_at,
        COUNT(iae.id) as equipment_count,
        GROUP_CONCAT(DISTINCT iae.status) as equipment_statuses
        FROM it_assessments ia
        LEFT JOIN it_assessment_equipment iae ON ia.id = iae.assessment_id
        WHERE ia.client_name = :client_name 
        AND ia.created_by = :user_id
        GROUP BY ia.id
        ORDER BY ia.assessment_date DESC, ia.created_at DESC";
    
    $stmt = $pdo->prepare($historyQuery);
    $stmt->execute([
        ':client_name' => $client_name,
        ':user_id' => $user_id
    ]);
    $assessments = $stmt->fetchAll();
    
    echo "Found " . count($assessments) . " assessments for this client\n";
    echo "===============================================\n\n";
    
    foreach($assessments as $assessment) {
        echo "Assessment ID: " . $assessment['id'] . "\n";
        echo "Date: " . $assessment['assessment_date'] . "\n";
        echo "Type: " . ($assessment['assessment_type'] ?: 'N/A') . "\n";
        echo "Office: " . ($assessment['office_name'] ?: 'N/A') . "\n";
        echo "Equipment Count: " . $assessment['equipment_count'] . "\n";
        echo "Equipment Statuses: " . ($assessment['equipment_statuses'] ?: 'N/A') . "\n";
        echo "---\n";
    }
    
} catch(Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
?>

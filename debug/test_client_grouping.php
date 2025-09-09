<?php
require_once __DIR__ . '/../config.php';

echo "Testing Client Grouping Logic...\n";
echo "================================\n\n";

try {
    // Test query to see if we can group assessments by client name
    $query = "SELECT 
        client_name,
        COUNT(*) as assessment_count,
        GROUP_CONCAT(id) as assessment_ids,
        GROUP_CONCAT(assessment_date) as dates
    FROM it_assessments 
    WHERE client_name IS NOT NULL AND client_name != ''
    GROUP BY client_name
    HAVING assessment_count > 1
    ORDER BY assessment_count DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Clients with multiple assessments:\n";
    echo "---------------------------------\n";
    
    if (count($results) > 0) {
        foreach($results as $row) {
            echo "Client: " . $row['client_name'] . "\n";
            echo "Number of assessments: " . $row['assessment_count'] . "\n";
            echo "Assessment IDs: " . $row['assessment_ids'] . "\n";
            echo "Dates: " . $row['dates'] . "\n";
            echo "---\n";
        }
    } else {
        echo "No clients found with multiple assessments.\n";
        echo "This is normal if you haven't created multiple assessments for the same client yet.\n";
    }
    
    // Test total assessment count
    $totalQuery = "SELECT COUNT(*) as total FROM it_assessments";
    $stmt = $pdo->prepare($totalQuery);
    $stmt->execute();
    $total = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "\nTotal assessments in database: " . $total['total'] . "\n";
    
    // Test the enhanced query we implemented
    echo "\nTesting enhanced grouping query...\n";
    echo "---------------------------------\n";
    
    $enhancedQuery = "SELECT 
        a.id,
        a.client_name,
        a.office_name,
        a.office_location,
        a.assessment_date,
        COUNT(e.id) as equipment_count,
        GROUP_CONCAT(DISTINCT e.status) as equipment_statuses,
        GROUP_CONCAT(DISTINCT e.inventory_equipment_id) as equipment_ids,
        COUNT(DISTINCT CASE WHEN same_client.id IS NOT NULL THEN same_client.id END) as total_client_assessments
    FROM it_assessments a
    LEFT JOIN it_assessment_equipment e ON a.id = e.assessment_id
    LEFT JOIN it_assessments same_client ON (
        same_client.client_name = a.client_name 
        AND same_client.client_name IS NOT NULL 
        AND same_client.client_name != ''
    )
    GROUP BY a.id
    ORDER BY a.assessment_date DESC
    LIMIT 5";
    
    $stmt = $pdo->prepare($enhancedQuery);
    $stmt->execute();
    $enhanced_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($enhanced_results as $row) {
        echo "Assessment ID: " . $row['id'] . "\n";
        echo "Client: " . ($row['client_name'] ?: 'N/A') . "\n";
        echo "Equipment Count: " . $row['equipment_count'] . "\n";
        echo "Total Client Assessments: " . $row['total_client_assessments'] . "\n";
        echo "---\n";
    }
    
} catch(Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
?>

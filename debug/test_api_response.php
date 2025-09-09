<?php
require_once __DIR__ . '/../config.php';

// Test the API response structure
$user_id = 1; // Test user ID
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Same query as in the API - UPDATED to count distinct equipment
$sql = "SELECT 
            MAX(a.id) as id,
            a.client_name,
            MAX(a.office_name) as office_name,
            MAX(a.office_location) as office_location,
            MAX(a.assessment_date) as assessment_date,
            MAX(a.assessment_type) as assessment_type,
            MAX(a.assessor_name) as assessor_name,
            a.created_by,
            MAX(a.created_at) as created_at,
            COUNT(DISTINCT e.inventory_equipment_id) as equipment_count,
            GROUP_CONCAT(
                COALESCE(ie.status, e.status) 
                ORDER BY a.assessment_date DESC, ie.date_modified DESC, e.id DESC
            ) as equipment_statuses,
            GROUP_CONCAT(DISTINCT e.inventory_equipment_id) as equipment_ids,
            GROUP_CONCAT(DISTINCT a.id ORDER BY a.assessment_date DESC) as grouped_assessment_ids,
            COUNT(DISTINCT a.id) as total_client_assessments,
            GROUP_CONCAT(DISTINCT a.assessment_date ORDER BY a.assessment_date DESC) as all_assessment_dates,
            GROUP_CONCAT(DISTINCT a.assessment_type ORDER BY a.assessment_date DESC) as all_assessment_types
        FROM it_assessments a
        LEFT JOIN it_assessment_equipment e ON a.id = e.assessment_id
        LEFT JOIN inventory_equipment ie ON e.inventory_equipment_id = ie.id
        WHERE a.created_by = ? 
        AND a.client_name IS NOT NULL 
        AND a.client_name != ''
        GROUP BY a.client_name, a.created_by 
        ORDER BY MAX(a.assessment_date) DESC 
        LIMIT 5";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>API Test Response - UPDATED Query with Distinct Equipment Count</h2>";
echo "<h3>SQL Query (now counts distinct equipment pieces):</h3>";
echo "<pre>" . htmlspecialchars($sql) . "</pre>";

echo "<h3>Key Changes:</h3>";
echo "<ul>";
echo "<li>Changed from SUM(CASE WHEN e.id IS NOT NULL THEN 1 ELSE 0 END) to COUNT(DISTINCT e.inventory_equipment_id)</li>";
echo "<li>Now counts unique equipment pieces per client, not total assessment entries</li>";
echo "<li>Example: If Jake has 3 equipment pieces assessed 2 times each, count = 3 (not 6)</li>";
echo "</ul>";

echo "<h3>Response Data:</h3>";
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo "<pre>";
print_r($data);
echo "</pre>";

echo "<h3>Status Analysis:</h3>";
foreach ($data as $index => $row) {
    $clientName = $row['client_name'];
    $totalAssessments = $row['total_client_assessments'];
    $equipmentStatuses = $row['equipment_statuses'];
    
    echo "<h4>Client: $clientName</h4>";
    echo "<p><strong>Total Assessments:</strong> $totalAssessments</p>";
    echo "<p><strong>Equipment Statuses (ordered by latest first):</strong> $equipmentStatuses</p>";
    
    if ($equipmentStatuses) {
        $statuses = explode(',', $equipmentStatuses);
        $statuses = array_filter(array_map('trim', $statuses));
        
        // Check if this is a "Multiple Clients" grouping or a single named client
        if (strpos($clientName, 'Multiple Clients') !== false) {
            $uniqueStatuses = array_unique($statuses);
            echo "<p><strong>Display Logic (Multiple Clients Entry):</strong> Show all unique statuses: " . implode(', ', $uniqueStatuses) . "</p>";
        } else {
            $latestStatus = $statuses[0] ?? 'N/A';
            echo "<p><strong>Display Logic (Single Named Client):</strong> Show latest status only: $latestStatus</p>";
        }
    }
    echo "<hr>";
}

echo "<h3>Expected DataTable Columns:</h3>";
echo "<ol>";
echo "<li>assessment_date</li>";
echo "<li>client_name</li>";
echo "<li>office_name</li>";
echo "<li>office_location</li>";
echo "<li>equipment_count</li>";
echo "<li>total_client_assessments</li>";
echo "<li>equipment_statuses</li>";
echo "<li>id (for actions)</li>";
echo "</ol>";

echo "<h3>Available Fields in Response:</h3>";
if (count($data) > 0) {
    echo "<ul>";
    foreach (array_keys($data[0]) as $field) {
        echo "<li>$field</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No data found for user_id = $user_id</p>";
}

$conn->close();
?>

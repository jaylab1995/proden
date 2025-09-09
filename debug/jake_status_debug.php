<?php
require_once __DIR__ . '/../config.php';

// Debug Jake's equipment status specifically
$user_id = 1;
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Jake Labrador Equipment Status Debug</h2>";

// First, let's see all assessments for Jake
$sql = "SELECT 
            a.id as assessment_id,
            a.client_name,
            a.assessment_date,
            a.assessment_type,
            e.id as equipment_id,
            e.status as assessment_status,
            e.inventory_equipment_id,
            ie.status as inventory_status,
            ie.date_modified as inventory_last_updated,
            ie.equipment_type,
            ie.property_number,
            ie.employee_name
        FROM it_assessments a
        LEFT JOIN it_assessment_equipment e ON a.id = e.assessment_id
        LEFT JOIN inventory_equipment ie ON e.inventory_equipment_id = ie.id
        WHERE a.client_name LIKE '%Jake%'
        ORDER BY a.assessment_date DESC, ie.date_modified DESC";

$result = $conn->query($sql);

echo "<h3>All Equipment for Jake Labrador:</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>
        <th>Assessment Date</th>
        <th>Assessment ID</th>
        <th>Equipment Type</th>
        <th>Property Number</th>
        <th>Assessment Status</th>
        <th>Inventory Status</th>
        <th>Inventory Last Updated</th>
      </tr>";

$equipmentStatuses = [];
while ($row = $result->fetch_assoc()) {
    $finalStatus = $row['inventory_status'] ?: $row['assessment_status'];
    $equipmentStatuses[] = $finalStatus;
    
    echo "<tr>";
    echo "<td>" . $row['assessment_date'] . "</td>";
    echo "<td>" . $row['assessment_id'] . "</td>";
    echo "<td>" . $row['equipment_type'] . "</td>";
    echo "<td>" . $row['property_number'] . "</td>";
    echo "<td style='background: " . ($row['assessment_status'] ? '#e6ffe6' : '#ffe6e6') . ";'>" . ($row['assessment_status'] ?: 'NULL') . "</td>";
    echo "<td style='background: " . ($row['inventory_status'] ? '#e6f3ff' : '#ffe6e6') . ";'>" . ($row['inventory_status'] ?: 'NULL') . "</td>";
    echo "<td>" . ($row['inventory_last_updated'] ?: 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h3>Current Status Logic:</h3>";
echo "<p><strong>Equipment Statuses Found:</strong> " . implode(', ', $equipmentStatuses) . "</p>";
echo "<p><strong>Latest Status (should be displayed):</strong> " . ($equipmentStatuses[0] ?? 'N/A') . "</p>";

// Now let's see what the grouped query returns
echo "<h3>Grouped Query Result (what the API returns):</h3>";
$grouped_sql = "SELECT 
            MAX(a.id) as id,
            a.client_name,
            GROUP_CONCAT(
                COALESCE(ie.status, e.status) 
                ORDER BY a.assessment_date DESC, ie.date_modified DESC, e.id DESC
            ) as equipment_statuses,
            COUNT(DISTINCT a.id) as total_client_assessments
        FROM it_assessments a
        LEFT JOIN it_assessment_equipment e ON a.id = e.assessment_id
        LEFT JOIN inventory_equipment ie ON e.inventory_equipment_id = ie.id
        WHERE a.client_name LIKE '%Jake%'
        GROUP BY a.client_name";

$grouped_result = $conn->query($grouped_sql);
if ($grouped_row = $grouped_result->fetch_assoc()) {
    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
    echo "<tr style='background: #f0f0f0;'>
            <th>Client Name</th>
            <th>Equipment Statuses (ordered)</th>
            <th>Total Assessments</th>
            <th>Display Logic</th>
          </tr>";
    
    $statuses = explode(',', $grouped_row['equipment_statuses']);
    $isMultipleClients = strpos($grouped_row['client_name'], 'Multiple Clients') !== false;
    
    echo "<tr>";
    echo "<td>" . $grouped_row['client_name'] . "</td>";
    echo "<td>" . $grouped_row['equipment_statuses'] . "</td>";
    echo "<td>" . $grouped_row['total_client_assessments'] . "</td>";
    
    if ($isMultipleClients) {
        $uniqueStatuses = array_unique($statuses);
        echo "<td style='background: #fff3cd;'>Multiple Clients Entry - Show all unique: " . implode(', ', $uniqueStatuses) . "</td>";
    } else {
        $latestStatus = $statuses[0] ?? 'N/A';
        echo "<td style='background: #d4edda;'>Single Named Client - Show latest only: " . $latestStatus . "</td>";
    }
    echo "</tr>";
    echo "</table>";
}

$conn->close();
?>

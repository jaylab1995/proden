<?php
require_once __DIR__ . '/../config.php';

// Debug Multiple Clients entries specifically
$user_id = 1;
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Multiple Clients Debug</h2>";

// First, let's see all unique client names
echo "<h3>All Unique Client Names:</h3>";
$sql = "SELECT DISTINCT client_name, COUNT(*) as assessment_count
        FROM it_assessments 
        WHERE created_by = ? 
        AND client_name IS NOT NULL 
        AND client_name != ''
        GROUP BY client_name
        ORDER BY assessment_count DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background: #f0f0f0;'><th>Client Name</th><th>Assessment Count</th><th>Type</th></tr>";

while ($row = $result->fetch_assoc()) {
    $clientName = $row['client_name'];
    $count = $row['assessment_count'];
    $type = strpos($clientName, 'Multiple Clients') !== false ? 'Multiple Clients Entry' : 'Single Named Client';
    
    echo "<tr>";
    echo "<td style='font-weight: bold;'>" . htmlspecialchars($clientName) . "</td>";
    echo "<td>" . $count . "</td>";
    echo "<td style='background: " . ($type === 'Multiple Clients Entry' ? '#fff3cd' : '#d4edda') . ";'>" . $type . "</td>";
    echo "</tr>";
}
echo "</table>";

// Now let's see the detailed equipment statuses for each client type
echo "<h3>Equipment Status Details by Client Type:</h3>";

$sql2 = "SELECT 
            a.client_name,
            COUNT(DISTINCT a.id) as total_assessments,
            GROUP_CONCAT(
                COALESCE(ie.status, e.status) 
                ORDER BY a.assessment_date DESC, ie.date_modified DESC, e.id DESC
            ) as equipment_statuses
        FROM it_assessments a
        LEFT JOIN it_assessment_equipment e ON a.id = e.assessment_id
        LEFT JOIN inventory_equipment ie ON e.inventory_equipment_id = ie.id
        WHERE a.created_by = ? 
        AND a.client_name IS NOT NULL 
        AND a.client_name != ''
        GROUP BY a.client_name
        ORDER BY total_assessments DESC";

$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param('i', $user_id);
$stmt2->execute();
$result2 = $stmt2->get_result();

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>
        <th>Client Name</th>
        <th>Total Assessments</th>
        <th>All Equipment Statuses</th>
        <th>Expected Display</th>
      </tr>";

while ($row = $result2->fetch_assoc()) {
    $clientName = $row['client_name'];
    $totalAssessments = $row['total_assessments'];
    $equipmentStatuses = $row['equipment_statuses'];
    
    $statuses = explode(',', $equipmentStatuses);
    $statuses = array_filter(array_map('trim', $statuses));
    
    echo "<tr>";
    echo "<td style='font-weight: bold;'>" . htmlspecialchars($clientName) . "</td>";
    echo "<td>" . $totalAssessments . "</td>";
    echo "<td style='font-family: monospace; font-size: 12px;'>" . htmlspecialchars($equipmentStatuses) . "</td>";
    
    // Determine what should be displayed
    if (strpos($clientName, 'Multiple Clients') !== false) {
        $uniqueStatuses = array_unique($statuses);
        echo "<td style='background: #fff3cd;'><strong>Multiple Clients:</strong> " . implode(', ', $uniqueStatuses) . "</td>";
    } else {
        $latestStatus = $statuses[0] ?? 'N/A';
        echo "<td style='background: #d4edda;'><strong>Single Client:</strong> " . $latestStatus . " (latest only)</td>";
    }
    echo "</tr>";
}
echo "</table>";

// Check if there are any actual "Multiple Clients" entries
echo "<h3>Search for 'Multiple Clients' Entries:</h3>";
$sql3 = "SELECT client_name, COUNT(*) as count 
         FROM it_assessments 
         WHERE created_by = ? 
         AND client_name LIKE '%Multiple%'
         GROUP BY client_name";

$stmt3 = $conn->prepare($sql3);
$stmt3->bind_param('i', $user_id);
$stmt3->execute();
$result3 = $stmt3->get_result();

if ($result3->num_rows > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
    echo "<tr style='background: #f0f0f0;'><th>Client Name</th><th>Count</th></tr>";
    while ($row = $result3->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['client_name']) . "</td>";
        echo "<td>" . $row['count'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange; font-weight: bold;'>⚠️ No 'Multiple Clients' entries found in the database.</p>";
    echo "<p>This might explain why you're not seeing multiple statuses. All entries appear to be single named clients.</p>";
}

echo "<h3>Manual Test - Create a 'Multiple Clients' Entry:</h3>";
echo "<p>To test the multiple status display, you can:</p>";
echo "<ol>";
echo "<li>Create an assessment with client_name = 'Multiple Clients (2)'</li>";
echo "<li>Add equipment with different statuses (e.g., 'Serviceable', 'Unserviceable', 'For Repair')</li>";
echo "<li>The system should then display all unique statuses for this entry</li>";
echo "</ol>";

$conn->close();
?>

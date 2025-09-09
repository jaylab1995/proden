<?php
require_once __DIR__ . '/../config.php';

// Debug Equipment Count Logic
$user_id = 1;
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Equipment Count Debug - Total Equipment vs Total Assessments</h2>";

echo "<h3>Comparison: Old Logic vs New Logic</h3>";

// Old logic (counts all equipment entries across all assessments)
$sql_old = "SELECT 
                a.client_name,
                SUM(CASE WHEN e.id IS NOT NULL THEN 1 ELSE 0 END) as old_equipment_count,
                COUNT(DISTINCT e.inventory_equipment_id) as new_equipment_count,
                COUNT(DISTINCT a.id) as total_assessments,
                GROUP_CONCAT(DISTINCT e.inventory_equipment_id) as equipment_ids,
                GROUP_CONCAT(DISTINCT ie.property_number) as property_numbers
            FROM it_assessments a
            LEFT JOIN it_assessment_equipment e ON a.id = e.assessment_id
            LEFT JOIN inventory_equipment ie ON e.inventory_equipment_id = ie.id
            WHERE a.created_by = ? 
            AND a.client_name IS NOT NULL 
            AND a.client_name != ''
            GROUP BY a.client_name
            ORDER BY total_assessments DESC";

$stmt = $conn->prepare($sql_old);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>
        <th>Client Name</th>
        <th>OLD Count<br><small>(All Equipment Entries)</small></th>
        <th>NEW Count<br><small>(Distinct Equipment)</small></th>
        <th>Total Assessments</th>
        <th>Equipment IDs</th>
        <th>Property Numbers</th>
        <th>Explanation</th>
      </tr>";

while ($row = $result->fetch_assoc()) {
    $clientName = $row['client_name'];
    $oldCount = $row['old_equipment_count'];
    $newCount = $row['new_equipment_count'];
    $totalAssessments = $row['total_assessments'];
    $equipmentIds = $row['equipment_ids'];
    $propertyNumbers = $row['property_numbers'];
    
    // Explanation of the difference
    if ($oldCount > $newCount) {
        $explanation = "Equipment assessed multiple times";
        $bgColor = '#fff3cd';
    } elseif ($oldCount == $newCount) {
        $explanation = "Each equipment assessed once";
        $bgColor = '#d4edda';
    } else {
        $explanation = "Possible data issue";
        $bgColor = '#f8d7da';
    }
    
    echo "<tr>";
    echo "<td style='font-weight: bold;'>" . htmlspecialchars($clientName) . "</td>";
    echo "<td style='text-align: center; background: #ffe6e6;'>" . $oldCount . "</td>";
    echo "<td style='text-align: center; background: #e6ffe6; font-weight: bold;'>" . $newCount . "</td>";
    echo "<td style='text-align: center;'>" . $totalAssessments . "</td>";
    echo "<td style='font-family: monospace; font-size: 11px; max-width: 150px; word-wrap: break-word;'>" . htmlspecialchars($equipmentIds) . "</td>";
    echo "<td style='font-family: monospace; font-size: 11px; max-width: 150px; word-wrap: break-word;'>" . htmlspecialchars($propertyNumbers) . "</td>";
    echo "<td style='background: $bgColor; font-size: 12px;'>" . $explanation . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>Detailed Equipment Analysis:</h3>";

// Get detailed equipment information
$sql_detail = "SELECT 
                a.client_name,
                a.assessment_date,
                ie.property_number,
                ie.equipment_type,
                ie.employee_name,
                COUNT(*) as times_assessed
            FROM it_assessments a
            LEFT JOIN it_assessment_equipment e ON a.id = e.assessment_id
            LEFT JOIN inventory_equipment ie ON e.inventory_equipment_id = ie.id
            WHERE a.created_by = ? 
            AND a.client_name IS NOT NULL 
            AND a.client_name != ''
            AND ie.property_number IS NOT NULL
            GROUP BY a.client_name, ie.property_number
            ORDER BY a.client_name, times_assessed DESC";

$stmt_detail = $conn->prepare($sql_detail);
$stmt_detail->bind_param('i', $user_id);
$stmt_detail->execute();
$result_detail = $stmt_detail->get_result();

$currentClient = '';
$clientEquipmentCount = 0;

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>
        <th>Client Name</th>
        <th>Property Number</th>
        <th>Equipment Type</th>
        <th>Employee Name</th>
        <th>Times Assessed</th>
      </tr>";

while ($row = $result_detail->fetch_assoc()) {
    if ($currentClient !== $row['client_name']) {
        if ($currentClient !== '') {
            echo "<tr style='background: #e9ecef; font-weight: bold;'>";
            echo "<td colspan='5'>Total Unique Equipment for {$currentClient}: {$clientEquipmentCount}</td>";
            echo "</tr>";
        }
        $currentClient = $row['client_name'];
        $clientEquipmentCount = 0;
    }
    
    $clientEquipmentCount++;
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['client_name']) . "</td>";
    echo "<td style='font-weight: bold;'>" . htmlspecialchars($row['property_number']) . "</td>";
    echo "<td>" . htmlspecialchars($row['equipment_type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['employee_name']) . "</td>";
    echo "<td style='text-align: center; " . ($row['times_assessed'] > 1 ? 'background: #fff3cd;' : '') . "'>" . $row['times_assessed'] . "</td>";
    echo "</tr>";
}

if ($currentClient !== '') {
    echo "<tr style='background: #e9ecef; font-weight: bold;'>";
    echo "<td colspan='5'>Total Unique Equipment for {$currentClient}: {$clientEquipmentCount}</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>Summary:</h3>";
echo "<ul>";
echo "<li><strong>OLD Logic:</strong> Counted all equipment entries across all assessments (could count same equipment multiple times)</li>";
echo "<li><strong>NEW Logic:</strong> Counts only distinct/unique equipment pieces per client (each equipment counted once)</li>";
echo "<li><strong>Result:</strong> 'Total Equipment' now shows the actual number of unique equipment pieces registered to each client</li>";
echo "</ul>";

echo "<h3>Example:</h3>";
echo "<p>If Jake Labrador has 3 equipment pieces but they were assessed 2 times each:</p>";
echo "<ul>";
echo "<li><strong>Old Count:</strong> 6 (3 equipment × 2 assessments)</li>";
echo "<li><strong>New Count:</strong> 3 (3 unique equipment pieces)</li>";
echo "</ul>";

$conn->close();
?>

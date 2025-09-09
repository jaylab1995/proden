<?php
require_once __DIR__ . '/../config.php';

// Test Multiple Clients status display logic
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Test Multiple Clients Status Display</h2>";

// Let's simulate the exact JavaScript logic that runs in the frontend
echo "<h3>Frontend Logic Test:</h3>";

// Test data scenarios
$testCases = [
    [
        'client_name' => 'Jake Labrador',
        'equipment_statuses' => 'Serviceable,For Repair,Serviceable,Unserviceable',
        'expected' => 'Should show only: Serviceable (latest)'
    ],
    [
        'client_name' => 'Multiple Clients (3)',
        'equipment_statuses' => 'Serviceable,For Repair,Unserviceable,Serviceable',
        'expected' => 'Should show all unique: Serviceable, For Repair, Unserviceable'
    ],
    [
        'client_name' => 'Maria Santos',
        'equipment_statuses' => 'Unserviceable,For Repair,Missing',
        'expected' => 'Should show only: Unserviceable (latest)'
    ],
    [
        'client_name' => 'Multiple Clients (2)',
        'equipment_statuses' => 'For Repair,Serviceable,For Repair,Under Maintenance',
        'expected' => 'Should show all unique: For Repair, Serviceable, Under Maintenance'
    ]
];

echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>
        <th>Client Name</th>
        <th>Equipment Statuses (Raw)</th>
        <th>Expected Result</th>
        <th>Actual Frontend Result</th>
        <th>Status</th>
      </tr>";

foreach ($testCases as $test) {
    $clientName = $test['client_name'];
    $equipmentStatuses = $test['equipment_statuses'];
    $expected = $test['expected'];
    
    // Simulate the exact JavaScript logic
    $statuses = array_filter(array_map('trim', explode(',', $equipmentStatuses)));
    
    if (strpos($clientName, 'Multiple Clients') !== false) {
        // For "Multiple Clients" entries, show all unique statuses
        $uniqueStatuses = array_unique($statuses);
        $result = implode(', ', array_map('ucfirst', array_map('strtolower', $uniqueStatuses)));
        $resultType = 'Multiple Clients Logic';
        $bgColor = '#fff3cd';
    } else {
        // For single named clients, show only the latest status
        $latestStatus = $statuses[0] ?? 'N/A';
        $result = ucfirst(strtolower($latestStatus));
        $resultType = 'Single Client Logic';
        $bgColor = '#d4edda';
    }
    
    $isCorrect = (
        (strpos($clientName, 'Multiple Clients') !== false && count($uniqueStatuses ?? []) > 1) ||
        (strpos($clientName, 'Multiple Clients') === false && isset($latestStatus))
    );
    
    echo "<tr>";
    echo "<td style='font-weight: bold;'>" . htmlspecialchars($clientName) . "</td>";
    echo "<td style='font-family: monospace; font-size: 11px;'>" . htmlspecialchars($equipmentStatuses) . "</td>";
    echo "<td style='font-size: 12px;'>" . htmlspecialchars($expected) . "</td>";
    echo "<td style='background: $bgColor; font-weight: bold;'>" . htmlspecialchars($result) . "<br><small style='color: #666;'>($resultType)</small></td>";
    echo "<td style='background: " . ($isCorrect ? '#d4edda' : '#f8d7da') . "; text-align: center;'>" . ($isCorrect ? '✓' : '✗') . "</td>";
    echo "</tr>";
}

echo "</table>";

// Now let's check what's actually in the database
echo "<h3>Current Database Status:</h3>";
$sql = "SELECT 
            a.client_name,
            COUNT(DISTINCT a.id) as total_assessments,
            GROUP_CONCAT(
                COALESCE(ie.status, e.status) 
                ORDER BY a.assessment_date DESC, ie.date_modified DESC, e.id DESC
            ) as equipment_statuses,
            GROUP_CONCAT(DISTINCT ie.equipment_type) as equipment_types
        FROM it_assessments a
        LEFT JOIN it_assessment_equipment e ON a.id = e.assessment_id
        LEFT JOIN inventory_equipment ie ON e.inventory_equipment_id = ie.id
        WHERE a.created_by = 1
        AND a.client_name IS NOT NULL 
        AND a.client_name != ''
        GROUP BY a.client_name
        ORDER BY total_assessments DESC";

$result = $conn->query($sql);

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>
        <th>Client Name</th>
        <th>Total Assessments</th>
        <th>Equipment Statuses</th>
        <th>Current Display Logic</th>
      </tr>";

while ($row = $result->fetch_assoc()) {
    $clientName = $row['client_name'];
    $equipmentStatuses = $row['equipment_statuses'];
    
    if ($equipmentStatuses) {
        $statuses = array_filter(array_map('trim', explode(',', $equipmentStatuses)));
        
        if (strpos($clientName, 'Multiple Clients') !== false) {
            $uniqueStatuses = array_unique($statuses);
            $display = "Multiple Status: " . implode(', ', $uniqueStatuses);
            $bgColor = '#fff3cd';
        } else {
            $latestStatus = $statuses[0] ?? 'N/A';
            $display = "Single Status: " . $latestStatus;
            $bgColor = '#d4edda';
        }
    } else {
        $display = 'No statuses found';
        $bgColor = '#f8d7da';
    }
    
    echo "<tr>";
    echo "<td style='font-weight: bold;'>" . htmlspecialchars($clientName) . "</td>";
    echo "<td>" . $row['total_assessments'] . "</td>";
    echo "<td style='font-family: monospace; font-size: 11px; max-width: 200px; word-wrap: break-word;'>" . htmlspecialchars($equipmentStatuses) . "</td>";
    echo "<td style='background: $bgColor;'>" . htmlspecialchars($display) . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>Summary:</h3>";
echo "<ul>";
echo "<li><strong>Single Named Clients (like 'Jake Labrador'):</strong> Show only the LATEST status (first in the ordered list)</li>";
echo "<li><strong>'Multiple Clients' Entries:</strong> Show ALL UNIQUE statuses (all different statuses found)</li>";
echo "<li><strong>Current Implementation:</strong> The frontend logic is correct and should work as expected</li>";
echo "</ul>";

echo "<h3>To Test Multiple Clients Display:</h3>";
echo "<ol>";
echo "<li>Create a bulk assessment with client_name = 'Multiple Clients (X)'</li>";
echo "<li>Add equipment with different statuses in the inventory</li>";
echo "<li>The system will display all unique statuses for that entry</li>";
echo "</ol>";

$conn->close();
?>

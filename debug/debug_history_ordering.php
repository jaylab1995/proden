<?php
require_once __DIR__ . '/../config.php';

// Debug Equipment History Ordering
$equipment_id = isset($_GET['equipment_id']) ? $_GET['equipment_id'] : 1; // Default to equipment ID 1

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Equipment History Ordering Debug</h2>";
echo "<p>Testing equipment ID: <strong>$equipment_id</strong></p>";

// Get equipment details
$equipment_sql = "SELECT * FROM inventory_equipment WHERE id = ?";
$stmt = $conn->prepare($equipment_sql);
$stmt->bind_param('i', $equipment_id);
$stmt->execute();
$equipment = $stmt->get_result()->fetch_assoc();

if ($equipment) {
    echo "<h3>Equipment Details:</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
    echo "<tr><th>Property Number</th><td>" . ($equipment['property_number'] ?: 'N/A') . "</td></tr>";
    echo "<tr><th>Equipment Type</th><td>" . ($equipment['equipment_type'] ?: 'N/A') . "</td></tr>";
    echo "<tr><th>Employee Name</th><td>" . ($equipment['employee_name'] ?: 'N/A') . "</td></tr>";
    echo "<tr><th>Current Inventory Status</th><td style='font-weight: bold; color: blue;'>" . ($equipment['status'] ?: 'N/A') . "</td></tr>";
    echo "<tr><th>Inventory Last Modified</th><td style='font-weight: bold; color: blue;'>" . ($equipment['date_modified'] ?: 'N/A') . "</td></tr>";
    echo "</table>";
} else {
    echo "<p style='color: red;'>Equipment with ID $equipment_id not found!</p>";
    echo "<h3>Available Equipment IDs:</h3>";
    $available_sql = "SELECT id, property_number, equipment_type, employee_name FROM inventory_equipment LIMIT 10";
    $available_result = $conn->query($available_sql);
    echo "<ul>";
    while ($row = $available_result->fetch_assoc()) {
        echo "<li><a href='?equipment_id=" . $row['id'] . "'>ID: " . $row['id'] . " - " . ($row['property_number'] ?: 'No Property Number') . " (" . ($row['equipment_type'] ?: 'Unknown Type') . ")</a></li>";
    }
    echo "</ul>";
    $conn->close();
    exit;
}

// Current assessment history query (as used in assessment_history.php)
echo "<h3>Current Assessment History Query Results:</h3>";
$current_sql = "SELECT 
    ia.id as assessment_id,
    ia.assessment_date,
    ia.client_name,
    ia.assessor_name,
    ia.created_at,
    iae.status as assessment_status,
    iae.assessment as assessment_type
    FROM it_assessment_equipment iae
    JOIN it_assessments ia ON iae.assessment_id = ia.id
    WHERE iae.inventory_equipment_id = ?
    ORDER BY ia.assessment_date DESC, ia.created_at DESC";

$stmt = $conn->prepare($current_sql);
$stmt->bind_param('i', $equipment_id);
$stmt->execute();
$assessments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>
        <th>Order</th>
        <th>Assessment Date</th>
        <th>Created At</th>
        <th>Client Name</th>
        <th>Assessment Status</th>
        <th>Assessment Type</th>
        <th>Is Latest?</th>
      </tr>";

foreach ($assessments as $index => $assessment) {
    $isLatest = $index === 0;
    $bgColor = $isLatest ? '#d4edda' : '#ffffff';
    
    echo "<tr style='background: $bgColor;'>";
    echo "<td style='text-align: center; font-weight: bold;'>" . ($index + 1) . "</td>";
    echo "<td>" . $assessment['assessment_date'] . "</td>";
    echo "<td>" . $assessment['created_at'] . "</td>";
    echo "<td>" . ($assessment['client_name'] ?: 'N/A') . "</td>";
    echo "<td style='font-weight: bold;'>" . ($assessment['assessment_status'] ?: 'N/A') . "</td>";
    echo "<td>" . ($assessment['assessment_type'] ?: 'N/A') . "</td>";
    echo "<td style='text-align: center;'>" . ($isLatest ? '✓ LATEST' : '') . "</td>";
    echo "</tr>";
}

if (empty($assessments)) {
    echo "<tr><td colspan='7' style='text-align: center; color: red;'>No assessment history found for this equipment</td></tr>";
}

echo "</table>";

// Better approach: Get the actual latest status from inventory + assessment combination
echo "<h3>Improved Query - Latest Status from Inventory vs Assessment:</h3>";

$improved_sql = "SELECT 
    'inventory' as source,
    ie.status as status,
    ie.date_modified as status_date,
    'Current Inventory Status' as description,
    ie.employee_name as related_info
    FROM inventory_equipment ie
    WHERE ie.id = ?
    
    UNION ALL
    
    SELECT 
    'assessment' as source,
    iae.status as status,
    ia.assessment_date as status_date,
    CONCAT('Assessment by ', ia.assessor_name) as description,
    ia.client_name as related_info
    FROM it_assessment_equipment iae
    JOIN it_assessments ia ON iae.assessment_id = ia.id
    WHERE iae.inventory_equipment_id = ?
    AND iae.status IS NOT NULL
    AND iae.status != ''
    
    ORDER BY status_date DESC";

$stmt = $conn->prepare($improved_sql);
$stmt->bind_param('ii', $equipment_id, $equipment_id);
$stmt->execute();
$all_statuses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>
        <th>Order</th>
        <th>Source</th>
        <th>Status</th>
        <th>Status Date</th>
        <th>Description</th>
        <th>Related Info</th>
        <th>Should Be Latest?</th>
      </tr>";

foreach ($all_statuses as $index => $status) {
    $isActualLatest = $index === 0;
    $bgColor = $isActualLatest ? '#d1ecf1' : '#ffffff';
    $source_color = $status['source'] === 'inventory' ? '#007bff' : '#28a745';
    
    echo "<tr style='background: $bgColor;'>";
    echo "<td style='text-align: center; font-weight: bold;'>" . ($index + 1) . "</td>";
    echo "<td style='color: $source_color; font-weight: bold;'>" . strtoupper($status['source']) . "</td>";
    echo "<td style='font-weight: bold;'>" . ($status['status'] ?: 'N/A') . "</td>";
    echo "<td>" . ($status['status_date'] ?: 'N/A') . "</td>";
    echo "<td>" . ($status['description'] ?: 'N/A') . "</td>";
    echo "<td>" . ($status['related_info'] ?: 'N/A') . "</td>";
    echo "<td style='text-align: center;'>" . ($isActualLatest ? '✓ TRUE LATEST' : '') . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>Analysis:</h3>";
echo "<ul>";
echo "<li><strong>Current Logic:</strong> Shows the first assessment in the assessment history as 'Latest'</li>";
echo "<li><strong>Problem:</strong> This may not be the actual latest status if inventory was updated after the last assessment</li>";
echo "<li><strong>Solution:</strong> Compare inventory status date with latest assessment date to determine true latest</li>";
echo "</ul>";

if (!empty($all_statuses)) {
    $latest_status = $all_statuses[0];
    echo "<div style='background: #d1ecf1; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
    echo "<h4>Recommended Latest Status:</h4>";
    echo "<p><strong>Status:</strong> " . $latest_status['status'] . "</p>";
    echo "<p><strong>Source:</strong> " . strtoupper($latest_status['source']) . "</p>";
    echo "<p><strong>Date:</strong> " . $latest_status['status_date'] . "</p>";
    echo "<p><strong>Description:</strong> " . $latest_status['description'] . "</p>";
    echo "</div>";
}

// Test different equipment IDs
echo "<h3>Test Other Equipment:</h3>";
$test_sql = "SELECT DISTINCT ie.id, ie.property_number, ie.equipment_type 
             FROM inventory_equipment ie 
             INNER JOIN it_assessment_equipment iae ON ie.id = iae.inventory_equipment_id 
             LIMIT 10";
$test_result = $conn->query($test_sql);
echo "<p>Equipment with assessment history:</p>";
echo "<ul>";
while ($row = $test_result->fetch_assoc()) {
    echo "<li><a href='?equipment_id=" . $row['id'] . "'>ID: " . $row['id'] . " - " . ($row['property_number'] ?: 'No Property Number') . " (" . ($row['equipment_type'] ?: 'Unknown Type') . ")</a></li>";
}
echo "</ul>";

$conn->close();
?>

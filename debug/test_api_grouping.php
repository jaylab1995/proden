<?php
// Test the new grouped API
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, 'http://localhost/proden/api/v1/itassess_view.php?user_id=1&start=0&length=10');
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);
if ($data && isset($data['data'])) {
    echo "API Response Test - Client Grouping\n";
    echo "===================================\n";
    echo "Total records: " . ($data['recordsTotal'] ?? 0) . "\n";
    echo "Showing " . count($data['data']) . " grouped clients:\n\n";
    
    foreach ($data['data'] as $row) {
        echo "Client: " . ($row['client_name'] ?? 'N/A') . "\n";
        echo "- Latest Assessment ID: " . ($row['id'] ?? 'N/A') . "\n";
        echo "- Latest Date: " . ($row['assessment_date'] ?? 'N/A') . "\n";
        echo "- Total Assessments: " . ($row['total_client_assessments'] ?? 0) . "\n";
        echo "- Equipment Count: " . ($row['equipment_count'] ?? 0) . "\n";
        echo "- All Assessment IDs: " . ($row['grouped_assessment_ids'] ?? 'N/A') . "\n";
        echo "---\n";
    }
} else {
    echo "Error or no data returned\n";
    echo "Response: " . $response . "\n";
}
?>

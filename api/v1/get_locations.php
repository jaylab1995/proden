<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get unique office locations from inventory_equipment table
    $locationQuery = "SELECT DISTINCT site_name 
                      FROM inventory_equipment 
                      WHERE site_name IS NOT NULL 
                      AND site_name != '' 
                      ORDER BY site_name ASC";
    
    $stmt = $pdo->prepare($locationQuery);
    $stmt->execute();
    $locations = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Filter out empty values and sort
    $locations = array_filter($locations, function($location) {
        return !empty(trim($location));
    });
    
    // Remove duplicates and re-index
    $locations = array_values(array_unique($locations));
    
    echo json_encode([
        'success' => true,
        'locations' => $locations,
        'count' => count($locations)
    ]);
    
} catch (PDOException $e) {
    error_log("Database error in get_locations.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
} catch (Exception $e) {
    error_log("General error in get_locations.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while fetching locations']);
}
?>

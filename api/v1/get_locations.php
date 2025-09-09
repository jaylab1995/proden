<?php
// Session configuration (MUST be before session_start())
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

session_start();
header('Content-Type: application/json');

// Note: Removed authentication check since office locations are public data
// Office locations are static data that don't require authentication

require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $locations = [];
    
    // Try to get unique office locations from inventory_equipment table
    $locationQuery = "SELECT DISTINCT site_name 
                      FROM inventory_equipment 
                      WHERE site_name IS NOT NULL 
                      AND site_name != '' 
                      ORDER BY site_name ASC";
    
    $stmt = $pdo->prepare($locationQuery);
    $stmt->execute();
    $dbLocations = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Filter out empty values
    $dbLocations = array_filter($dbLocations, function($location) {
        return !empty(trim($location));
    });
    
    if (count($dbLocations) > 0) {
        $locations = array_values(array_unique($dbLocations));
        error_log("get_locations.php: Found " . count($locations) . " locations from database");
    } else {
        // Use static fallback locations if no database locations found
        $locations = [
            'DSWD Field Office V (Rawis)',
            'DSWD Field Office V (Buraguis)',
            'KALAHI and SLP RPMO',
            'POO Albay',
            'SWAD and POO Camarines Sur',
            'SWAD and POO Camarines Norte',
            'SWAD and POO Masbate',
            'SWAD and POO Catanduanes',
            'SWAD and POO Sorsogon',
            'AICS-CIS RPMO'
        ];
        error_log("get_locations.php: Using fallback static locations");
    }
    
    echo json_encode([
        'success' => true,
        'locations' => $locations,
        'count' => count($locations),
        'source' => count($dbLocations) > 0 ? 'database' : 'static'
    ]);
    
} catch (PDOException $e) {
    error_log("Database error in get_locations.php: " . $e->getMessage());
    
    // Return static locations on database error
    $staticLocations = [
        'DSWD Field Office V (Rawis)',
        'DSWD Field Office V (Buraguis)',
        'KALAHI and SLP RPMO',
        'POO Albay',
        'SWAD and POO Camarines Sur',
        'SWAD and POO Camarines Norte',
        'SWAD and POO Masbate',
        'SWAD and POO Catanduanes',
        'SWAD and POO Sorsogon',
        'AICS-CIS RPMO'
    ];
    
    echo json_encode([
        'success' => true,
        'locations' => $staticLocations,
        'count' => count($staticLocations),
        'source' => 'static_fallback'
    ]);
} catch (Exception $e) {
    error_log("General error in get_locations.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while fetching locations']);
}
?>

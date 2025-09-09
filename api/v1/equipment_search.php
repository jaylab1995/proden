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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $query = $_POST['query'] ?? '';
    
    if (empty($query)) {
        echo json_encode(['success' => false, 'message' => 'Search query is required']);
        exit;
    }
    
    // Search equipment in inventory
    $searchQuery = "SELECT 
        id, equipment_type, property_number, serial_number, 
        brand, model, employee_name, site_name, status, division
        FROM inventory_equipment 
        WHERE 
            property_number LIKE :query OR 
            serial_number LIKE :query OR 
            employee_name LIKE :query OR 
            equipment_type LIKE :query OR
            brand LIKE :query OR
            model LIKE :query OR
            site_name LIKE :query
        ORDER BY property_number ASC
        LIMIT 20";
    
    $stmt = $pdo->prepare($searchQuery);
    $stmt->execute([':query' => "%$query%"]);
    $equipment = $stmt->fetchAll();
    
    if (count($equipment) > 0) {
        // Format response to match existing assessment interface expectations
        $formatted_results = array_map(function($item) {
            return [
                'id' => $item['id'],
                'inventory_equipment_id' => $item['id'], // For new integrated workflow
                'category' => $item['equipment_type'],
                'unitName' => ($item['brand'] && $item['model']) ? 
                    $item['brand'] . ' ' . $item['model'] : 
                    ($item['brand'] ?: ($item['model'] ?: 'Unknown Equipment')),
                'model' => $item['model'],
                'serialNumber' => $item['serial_number'],
                'propertyNumber' => $item['property_number'],
                'status' => $item['status'],
                'employee_name' => $item['employee_name'],
                'site_name' => $item['site_name'],
                'division' => $item['division'],
                'brand' => $item['brand'],
                'equipment_type' => $item['equipment_type'],
                // Also include direct database field names for compatibility
                'property_number' => $item['property_number'],
                'serial_number' => $item['serial_number']
            ];
        }, $equipment);
        
        echo json_encode([
            'success' => true,
            'data' => $formatted_results,
            'count' => count($formatted_results)
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No equipment found matching your search criteria'
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Database error in equipment_search.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
} catch (Exception $e) {
    error_log("General error in equipment_search.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while searching equipment']);
}
?>

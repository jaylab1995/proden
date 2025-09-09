<?php
ob_start();
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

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
    $equipment_id = $_POST['equipment_id'] ?? '';
    
    if (empty($equipment_id)) {
        echo json_encode(['success' => false, 'message' => 'Equipment ID is required']);
        exit;
    }
    
    // Create PDO connection using the constants from config.php
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // First, get equipment details
    $equipmentQuery = "SELECT 
        ie.equipment_type, ie.property_number, ie.serial_number,
        ie.brand, ie.model, ie.employee_name, ie.site_name, ie.division,
        ie.status, ie.date_modified
        FROM inventory_equipment ie
        WHERE ie.id = ?";
    
    $stmt = $pdo->prepare($equipmentQuery);
    $stmt->execute([$equipment_id]);
    $equipment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$equipment) {
        echo json_encode(['success' => false, 'message' => 'Equipment not found']);
        exit;
    }
    
    // Get basic assessment history - only using columns that definitely exist
    $historyQuery = "SELECT 
        ia.id as assessment_id,
        ia.assessment_date,
        ia.client_name,
        ia.office_name,
        ia.office_location,
        ia.assessor_name,
        ia.created_by,
        ia.created_at,
        iae.assessment_findings,
        iae.recommendations
        FROM it_assessment_equipment iae
        JOIN it_assessments ia ON iae.assessment_id = ia.id
        WHERE iae.inventory_equipment_id = ?
        ORDER BY ia.assessment_date DESC, ia.created_at DESC";
    
    $stmt = $pdo->prepare($historyQuery);
    $stmt->execute([$equipment_id]);
    $assessments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Add default values for missing fields
    foreach ($assessments as &$assessment) {
        $assessment['priority_level'] = $assessment['priority_level'] ?? 'Medium';
        $assessment['estimated_cost'] = $assessment['estimated_cost'] ?? 0;
        $assessment['assessment_status'] = $assessment['assessment_status'] ?? 'Completed';
        $assessment['assessment_type'] = $assessment['assessment_type'] ?? 'Initial';
        $assessment['image_path'] = $assessment['image_path'] ?? null;
        $assessment['pdf_path'] = $assessment['pdf_path'] ?? null;
    }
    
    // Get the latest assessment date
    $latest_assessment_date = !empty($assessments) ? $assessments[0]['assessment_date'] : null;
    $inventory_modified = $equipment['date_modified'] ?? null;
    
    // Determine if inventory is newer than assessments
    $inventory_is_newer = false;
    if ($inventory_modified && $latest_assessment_date) {
        $inventory_ts = strtotime($inventory_modified);
        $assessment_ts = strtotime($latest_assessment_date);
        $inventory_is_newer = $inventory_ts > $assessment_ts;
    } elseif ($inventory_modified && !$latest_assessment_date) {
        $inventory_is_newer = true;
    }
    
    // Prepare response data
    $response_data = [
        'assessments' => $assessments,
        'inventory_status' => $equipment['status'] ?? 'Unknown',
        'inventory_modified' => $inventory_modified,
        'latest_assessment_date' => $latest_assessment_date,
        'inventory_is_newer' => $inventory_is_newer
    ];
    
    echo json_encode([
        'success' => true,
        'equipment' => $equipment,
        'data' => $response_data,
        'total_assessments' => count($assessments)
    ]);
    
} catch (PDOException $e) {
    ob_clean();
    error_log("Database error in assessment_history.php: " . $e->getMessage());
    error_log("Equipment ID: " . $equipment_id);
    echo json_encode([
        'success' => false, 
        'message' => 'Database error occurred',
        'error_details' => $e->getMessage(),
        'sql_error' => $e->getCode(),
        'equipment_id' => $equipment_id,
        'debug_trace' => $e->getTraceAsString()
    ]);
} catch (Exception $e) {
    ob_clean();
    error_log("General error in assessment_history.php: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'An error occurred while fetching assessment history',
        'error_details' => $e->getMessage(),
        'equipment_id' => $equipment_id,
        'debug_trace' => $e->getTraceAsString()
    ]);
}
?>

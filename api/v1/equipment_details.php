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
    $equipment_ids = json_decode($_POST['equipment_ids'] ?? '[]', true);
    
    if (empty($equipment_ids)) {
        echo json_encode(['success' => false, 'message' => 'No equipment IDs provided']);
        exit;
    }
    
    // Create placeholders for IN clause
    $placeholders = implode(',', array_fill(0, count($equipment_ids), '?'));
    
    // Get detailed equipment information - comprehensive data
    $query = "SELECT 
        id, date_entered, site_name, employee_name, ad_user, position, 
        program_section, computer_hostname, equipment_type, acquisition_type, 
        operating_system, administration_type, with_xdr, device_custodian, 
        remarks, date_acquisition, serial_number, lan_mac_address, 
        wireless_mac_address, date_modified, with_naming_convention, 
        os_update, property_number, division, brand, model, domain_name, 
        processor, ram_gb, office_product_key, office_email_account, 
        endpoint_security, os_product_key, recorded_by, recent_assessment_date, 
        assessment_conducted_by, status, findings, assessment_attachment, 
        assessment_remarks, created_at, updated_at
        FROM inventory_equipment 
        WHERE id IN ($placeholders)
        ORDER BY property_number ASC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($equipment_ids);
    $equipment = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => $equipment
    ]);
    
} catch (PDOException $e) {
    error_log("Database error in equipment_details.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
} catch (Exception $e) {
    error_log("General error in equipment_details.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while fetching equipment details']);
}
?>

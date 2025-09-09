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
    // Get form data
    $data = [
        'site_name' => $_POST['site_name'] ?? '',
        'employee_name' => $_POST['employee_name'] ?? '',
        'ad_user' => $_POST['ad_user'] ?? '',
        'position' => $_POST['position'] ?? '',
        'program_section' => $_POST['program_section'] ?? '',
        'computer_hostname' => $_POST['computer_hostname'] ?? '',
        'equipment_type' => $_POST['equipment_type'] ?? '',
        'acquisition_type' => $_POST['acquisition_type'] ?? '',
        'operating_system' => $_POST['operating_system'] ?? '',
        'administration_type' => $_POST['administration_type'] ?? '',
        'with_xdr' => isset($_POST['with_xdr']) ? 1 : 0,
        'device_custodian' => $_POST['device_custodian'] ?? '',
        'remarks' => $_POST['remarks'] ?? '',
        'date_acquisition' => $_POST['date_acquisition'] ?? null,
        'serial_number' => $_POST['serial_number'] ?? '',
        'lan_mac_address' => $_POST['lan_mac_address'] ?? '',
        'wireless_mac_address' => $_POST['wireless_mac_address'] ?? '',
        'with_naming_convention' => isset($_POST['with_naming_convention']) ? 1 : 0,
        'os_update' => isset($_POST['os_update']) ? 1 : 0,
        'property_number' => $_POST['property_number'] ?? '',
        'division' => $_POST['division'] ?? '',
        'brand' => $_POST['brand'] ?? '',
        'model' => $_POST['model'] ?? '',
        'domain_name' => $_POST['domain_name'] ?? '',
        'processor' => $_POST['processor'] ?? '',
        'ram_gb' => !empty($_POST['ram_gb']) ? intval($_POST['ram_gb']) : null,
        'office_product_key' => $_POST['office_product_key'] ?? '',
        'office_email_account' => $_POST['office_email_account'] ?? '',
        'endpoint_security' => $_POST['endpoint_security'] ?? '',
        'os_product_key' => $_POST['os_product_key'] ?? '',
        'recorded_by' => $_POST['recorded_by'] ?? '',
        'recent_assessment_date' => $_POST['recent_assessment_date'] ?? null,
        'assessment_conducted_by' => $_POST['assessment_conducted_by'] ?? '',
        'status' => $_POST['status'] ?? 'Serviceable',
        'findings' => $_POST['findings'] ?? '',
        'assessment_attachment' => $_POST['assessment_attachment'] ?? '',
        'assessment_remarks' => $_POST['assessment_remarks'] ?? ''
    ];

    // Validate required fields
    $required_fields = ['site_name', 'employee_name', 'position', 'program_section', 'equipment_type', 'acquisition_type', 'brand', 'model', 'serial_number', 'property_number', 'division', 'device_custodian', 'recorded_by', 'status'];
    
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => "Field '$field' is required"]);
            exit;
        }
    }

    // Check if property number or serial number already exists
    $checkQuery = "SELECT id FROM inventory_equipment WHERE property_number = :property_number OR serial_number = :serial_number";
    $checkStmt = $pdo->prepare($checkQuery);
    $checkStmt->execute([
        ':property_number' => $data['property_number'],
        ':serial_number' => $data['serial_number']
    ]);
    
    if ($checkStmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Property number or serial number already exists']);
        exit;
    }

    // Prepare the insert query
    $insertQuery = "INSERT INTO inventory_equipment (
        site_name, employee_name, ad_user, position, program_section,
        computer_hostname, equipment_type, acquisition_type, operating_system,
        administration_type, with_xdr, device_custodian, remarks,
        date_acquisition, serial_number, lan_mac_address, wireless_mac_address,
        with_naming_convention, os_update, property_number, division,
        brand, model, domain_name, processor, ram_gb,
        office_product_key, office_email_account, endpoint_security,
        os_product_key, recorded_by, recent_assessment_date,
        assessment_conducted_by, status, findings, assessment_attachment,
        assessment_remarks, date_entered, created_at, updated_at
    ) VALUES (
        :site_name, :employee_name, :ad_user, :position, :program_section,
        :computer_hostname, :equipment_type, :acquisition_type, :operating_system,
        :administration_type, :with_xdr, :device_custodian, :remarks,
        :date_acquisition, :serial_number, :lan_mac_address, :wireless_mac_address,
        :with_naming_convention, :os_update, :property_number, :division,
        :brand, :model, :domain_name, :processor, :ram_gb,
        :office_product_key, :office_email_account, :endpoint_security,
        :os_product_key, :recorded_by, :recent_assessment_date,
        :assessment_conducted_by, :status, :findings, :assessment_attachment,
        :assessment_remarks, NOW(), NOW(), NOW()
    )";

    $insertStmt = $pdo->prepare($insertQuery);
    
    // Convert empty dates to null
    if (empty($data['date_acquisition'])) {
        $data['date_acquisition'] = null;
    }
    if (empty($data['recent_assessment_date'])) {
        $data['recent_assessment_date'] = null;
    }

    $success = $insertStmt->execute($data);

    if ($success) {
        $equipmentId = $pdo->lastInsertId();
        
        // Log the action
        error_log("Equipment added successfully. ID: $equipmentId, Property Number: " . $data['property_number'] . ", Added by: " . $data['recorded_by']);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Equipment added successfully',
            'equipment_id' => $equipmentId
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add equipment']);
    }

} catch (PDOException $e) {
    error_log("Database error in inventory_add.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
} catch (Exception $e) {
    error_log("General error in inventory_add.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while adding equipment']);
}
?>

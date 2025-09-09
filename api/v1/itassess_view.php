<?php
// Start output buffering
ob_start();

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once __DIR__ . '/../../config.php';

// Clear buffer
ob_clean();

try {
    // Get parameters
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        throw new Exception("Database connection failed");
    }

    // If specific assessment ID is requested
    if ($id) {
        // Get assessment details
        $sql = "SELECT * FROM it_assessments WHERE id = ? AND created_by = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $assessment = $result->fetch_assoc();
        
        if (!$assessment) {
            throw new Exception('Assessment not found');
        }

        // Get equipment details with comprehensive inventory data
        $eq_sql = "SELECT 
            ae.*,
            ie.date_entered, ie.site_name, ie.employee_name, ie.ad_user, 
            ie.position, ie.program_section, ie.computer_hostname, 
            ie.equipment_type, ie.acquisition_type, ie.operating_system, 
            ie.administration_type, ie.with_xdr, ie.device_custodian, 
            ie.remarks as inventory_remarks, ie.date_acquisition, 
            ie.serial_number, ie.lan_mac_address, ie.wireless_mac_address, 
            ie.date_modified, ie.with_naming_convention, ie.os_update, 
            ie.property_number, ie.division, ie.brand, ie.model, 
            ie.domain_name, ie.processor, ie.ram_gb, ie.office_product_key, 
            ie.office_email_account, ie.endpoint_security, ie.os_product_key, 
            ie.recorded_by, ie.recent_assessment_date, ie.assessment_conducted_by, 
            ie.status as inventory_status, ie.findings as inventory_findings, 
            ie.assessment_attachment, ie.assessment_remarks as inventory_assessment_remarks,
            ie.created_at, ie.updated_at
        FROM it_assessment_equipment ae
        LEFT JOIN inventory_equipment ie ON ae.inventory_equipment_id = ie.id
        WHERE ae.assessment_id = ?";
        $eq_stmt = $conn->prepare($eq_sql);
        $eq_stmt->bind_param('i', $id);
        $eq_stmt->execute();
        $equipment = $eq_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Merge assessment and inventory data for each equipment
        foreach ($equipment as &$eq) {
            // Use assessment data first, fall back to inventory data
            $eq['category'] = $eq['category'] ?: $eq['equipment_type'];
            $eq['unit_name'] = $eq['unit_name'] ?: $eq['computer_hostname'];
            $eq['status'] = $eq['status'] ?: $eq['inventory_status'];
            $eq['assessment'] = $eq['assessment'] ?: $eq['inventory_findings'];
            $eq['remarks'] = $eq['remarks'] ?: $eq['inventory_remarks'];
            
            // Add inventory-specific fields that might be missing
            if (!isset($eq['assigned_to']) && isset($eq['employee_name'])) {
                $eq['assigned_to'] = $eq['employee_name'];
            }
            if (!isset($eq['location']) && isset($eq['site_name'])) {
                $eq['location'] = $eq['site_name'];
            }
            if (!isset($eq['office']) && isset($eq['division'])) {
                $eq['office'] = $eq['division'];
            }
        }

        // Combine data
        $assessment['equipment_details'] = $equipment;

        echo json_encode([
            'success' => true,
            'data' => $assessment
        ]);
        exit;
    }

    // For DataTables listing
    $start = isset($_GET['start']) ? intval($_GET['start']) : 0;
    $length = isset($_GET['length']) ? intval($_GET['length']) : 10;
    $search = isset($_GET['search']['value']) ? $_GET['search']['value'] : '';

    // Enhanced query for listing assessments grouped by client name
    $sql = "SELECT 
                MAX(a.id) as id,
                a.client_name,
                MAX(a.office_name) as office_name,
                MAX(a.office_location) as office_location,
                MAX(a.assessment_date) as assessment_date,
                MAX(a.assessment_type) as assessment_type,
                MAX(a.assessor_name) as assessor_name,
                a.created_by,
                MAX(a.created_at) as created_at,
                COUNT(DISTINCT e.inventory_equipment_id) as equipment_count,
                GROUP_CONCAT(
                    COALESCE(ie.status, e.status) 
                    ORDER BY a.assessment_date DESC, ie.date_modified DESC, e.id DESC
                ) as equipment_statuses,
                GROUP_CONCAT(DISTINCT e.inventory_equipment_id) as equipment_ids,
                GROUP_CONCAT(DISTINCT a.id ORDER BY a.assessment_date DESC) as grouped_assessment_ids,
                COUNT(DISTINCT a.id) as total_client_assessments,
                GROUP_CONCAT(DISTINCT a.assessment_date ORDER BY a.assessment_date DESC) as all_assessment_dates,
                GROUP_CONCAT(DISTINCT a.assessment_type ORDER BY a.assessment_date DESC) as all_assessment_types
            FROM it_assessments a
            LEFT JOIN it_assessment_equipment e ON a.id = e.assessment_id
            LEFT JOIN inventory_equipment ie ON e.inventory_equipment_id = ie.id
            WHERE a.created_by = ? 
            AND a.client_name IS NOT NULL 
            AND a.client_name != ''";
    
    $params = [$user_id];

    // Add search condition
    if ($search) {
        $sql .= " AND (
            a.client_name LIKE ? OR 
            a.office_name LIKE ? OR 
            a.office_location LIKE ?
        )";
        $searchTerm = "%{$search}%";
        $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
    }

    $sql .= " GROUP BY a.client_name, a.created_by ORDER BY MAX(a.assessment_date) DESC LIMIT ? OFFSET ?";
    $params = array_merge($params, [$length, $start]);

    // Get total count of unique clients
    $total_sql = "SELECT COUNT(DISTINCT client_name) as count 
                  FROM it_assessments 
                  WHERE created_by = ? 
                  AND client_name IS NOT NULL 
                  AND client_name != ''";
    $total_stmt = $conn->prepare($total_sql);
    $total_stmt->bind_param('i', $user_id);
    $total_stmt->execute();
    $total = $total_stmt->get_result()->fetch_assoc()['count'];

    // Execute main query
    $stmt = $conn->prepare($sql);
    
    // Build parameter types dynamically
    $types = 'i'; // user_id is integer
    if ($search) {
        $types .= 'sss'; // search terms are strings
    }
    $types .= 'ii'; // length and start are integers
    
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode([
        'draw' => isset($_GET['draw']) ? intval($_GET['draw']) : 0,
        'recordsTotal' => $total,
        'recordsFiltered' => $total,
        'data' => $data
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
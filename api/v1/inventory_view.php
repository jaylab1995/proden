<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../config.php';

try {
    // Log the request for debugging
    error_log("inventory_view.php called with POST data: " . print_r($_POST, true));
    
    // Test database connection first
    $pdo->query("SELECT 1");
    
    // Check if table exists
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'inventory_equipment'");
    if ($tableCheck->rowCount() === 0) {
        throw new Exception("Table 'inventory_equipment' does not exist. Please create it first.");
    }
    
    // Get DataTable parameters
    $draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
    $start = isset($_POST['start']) ? intval($_POST['start']) : 0;
    $length = isset($_POST['length']) ? intval($_POST['length']) : 25;
    $search = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
    $orderColumn = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
    $orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'DESC';

    // Define column mapping
    $columns = [
        0 => 'id',
        1 => 'date_entered',
        2 => 'site_name',
        3 => 'employee_name',
        4 => 'ad_user',
        5 => 'position',
        6 => 'program_section',
        7 => 'computer_hostname',
        8 => 'equipment_type',
        9 => 'acquisition_type',
        10 => 'operating_system',
        11 => 'administration_type',
        12 => 'with_xdr',
        13 => 'device_custodian',
        14 => 'remarks',
        15 => 'date_acquisition',
        16 => 'serial_number',
        17 => 'lan_mac_address',
        18 => 'wireless_mac_address',
        19 => 'date_modified',
        20 => 'with_naming_convention',
        21 => 'os_update',
        22 => 'property_number',
        23 => 'division',
        24 => 'brand',
        25 => 'model',
        26 => 'domain_name',
        27 => 'processor',
        28 => 'ram_gb',
        29 => 'office_product_key',
        30 => 'office_email_account',
        31 => 'endpoint_security',
        32 => 'os_product_key',
        33 => 'recorded_by',
        34 => 'recent_assessment_date',
        35 => 'assessment_conducted_by',
        36 => 'status',
        37 => 'findings',
        38 => 'assessment_attachment',
        39 => 'assessment_remarks'
    ];

    $orderColumnName = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'id';

    // Base query
    $baseQuery = "FROM inventory_equipment WHERE 1=1";
    $whereConditions = [];
    $params = [];

    // Add search condition
    if (!empty($search)) {
        $searchColumns = [
            'site_name', 'employee_name', 'ad_user', 'position', 'program_section',
            'computer_hostname', 'equipment_type', 'brand', 'model', 'serial_number',
            'property_number', 'division', 'status', 'findings'
        ];
        
        $searchConditions = [];
        foreach ($searchColumns as $column) {
            $searchConditions[] = "$column LIKE :search";
        }
        $whereConditions[] = "(" . implode(" OR ", $searchConditions) . ")";
        $params[':search'] = "%$search%";
    }

    // Build final WHERE clause
    $whereClause = "";
    if (!empty($whereConditions)) {
        $whereClause = " AND " . implode(" AND ", $whereConditions);
    }

    // Get total records count
    $totalQuery = "SELECT COUNT(*) as total $baseQuery";
    $totalStmt = $pdo->prepare($totalQuery);
    $totalStmt->execute();
    $totalRecords = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Get filtered records count
    $filteredQuery = "SELECT COUNT(*) as total $baseQuery $whereClause";
    $filteredStmt = $pdo->prepare($filteredQuery);
    $filteredStmt->execute($params);
    $filteredRecords = $filteredStmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Get the actual data
    $dataQuery = "SELECT 
        id,
        id as no,
        DATE_FORMAT(date_entered, '%Y-%m-%d') as date_entered,
        site_name,
        employee_name,
        ad_user,
        position,
        program_section,
        computer_hostname,
        equipment_type,
        acquisition_type,
        operating_system,
        administration_type,
        with_xdr,
        device_custodian,
        remarks,
        DATE_FORMAT(date_acquisition, '%Y-%m-%d') as date_acquisition,
        serial_number,
        lan_mac_address,
        wireless_mac_address,
        DATE_FORMAT(date_modified, '%Y-%m-%d %H:%i') as date_modified,
        with_naming_convention,
        os_update,
        property_number,
        division,
        brand,
        model,
        domain_name,
        processor,
        ram_gb,
        office_product_key,
        office_email_account,
        endpoint_security,
        os_product_key,
        recorded_by,
        DATE_FORMAT(recent_assessment_date, '%Y-%m-%d') as recent_assessment_date,
        assessment_conducted_by,
        status,
        findings,
        assessment_attachment,
        assessment_remarks
        $baseQuery $whereClause 
        ORDER BY $orderColumnName $orderDir 
        LIMIT :start, :length";

    $dataStmt = $pdo->prepare($dataQuery);
    
    // Bind search parameters
    foreach ($params as $key => $value) {
        $dataStmt->bindValue($key, $value);
    }
    
    // Bind pagination parameters
    $dataStmt->bindValue(':start', $start, PDO::PARAM_INT);
    $dataStmt->bindValue(':length', $length, PDO::PARAM_INT);
    
    $dataStmt->execute();
    $data = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

    // Format data for DataTable
    $formattedData = [];
    foreach ($data as $row) {
        // Format some fields for better display
        $row['with_xdr'] = $row['with_xdr'] ? 'Yes' : 'No';
        $row['with_naming_convention'] = $row['with_naming_convention'] ? 'Yes' : 'No';
        $row['os_update'] = $row['os_update'] ? 'Updated' : 'Needs Update';
        
        // Truncate long text fields for table display
        if (strlen($row['remarks']) > 50) {
            $row['remarks'] = substr($row['remarks'], 0, 50) . '...';
        }
        if (strlen($row['findings']) > 50) {
            $row['findings'] = substr($row['findings'], 0, 50) . '...';
        }
        if (strlen($row['assessment_remarks']) > 50) {
            $row['assessment_remarks'] = substr($row['assessment_remarks'], 0, 50) . '...';
        }

        // Format RAM
        if ($row['ram_gb']) {
            $row['ram_gb'] = $row['ram_gb'] . ' GB';
        }

        $formattedData[] = $row;
    }

    // Prepare response
    $response = [
        'draw' => $draw,
        'recordsTotal' => $totalRecords,
        'recordsFiltered' => $filteredRecords,
        'data' => $formattedData
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    error_log("Database error in inventory_view.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database error occurred']);
} catch (Exception $e) {
    error_log("General error in inventory_view.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'An error occurred while fetching data']);
}
?>

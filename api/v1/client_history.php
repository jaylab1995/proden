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
    $client_name = $_POST['client_name'] ?? '';
    $user_id = $_POST['user_id'] ?? '';
    
    if (empty($client_name)) {
        echo json_encode(['success' => false, 'message' => 'Client name is required']);
        exit;
    }
    
    if (empty($user_id)) {
        echo json_encode(['success' => false, 'message' => 'User ID is required']);
        exit;
    }
    
    // Get all assessments for this client by this user
    $historyQuery = "SELECT 
        ia.id,
        ia.assessment_date,
        ia.assessment_type,
        ia.client_name,
        ia.office_name,
        ia.office_location,
        ia.assessor_name,
        ia.created_by,
        ia.created_at,
        COUNT(iae.id) as equipment_count,
        GROUP_CONCAT(DISTINCT iae.status) as equipment_statuses
        FROM it_assessments ia
        LEFT JOIN it_assessment_equipment iae ON ia.id = iae.assessment_id
        WHERE ia.client_name = :client_name 
        AND ia.created_by = :user_id
        GROUP BY ia.id
        ORDER BY ia.assessment_date DESC, ia.created_at DESC";
    
    $stmt = $pdo->prepare($historyQuery);
    $stmt->execute([
        ':client_name' => $client_name,
        ':user_id' => $user_id
    ]);
    $assessments = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'client_name' => $client_name,
        'assessments' => $assessments,
        'total_assessments' => count($assessments)
    ]);
    
} catch (PDOException $e) {
    error_log("Database error in client_history.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
} catch (Exception $e) {
    error_log("General error in client_history.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while fetching client assessment history']);
}
?>

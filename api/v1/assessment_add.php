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
    // Begin transaction
    $pdo->beginTransaction();
    
    // Get form data
    $assessment_date = $_POST['assessment_date'] ?? '';
    $assessment_type = $_POST['assessment_type'] ?? '';
    $client_name = $_POST['client_name'] ?? '';
    $assessor_name = $_POST['assessor_name'] ?? '';
    $office_name = $_POST['office_name'] ?? '';
    $office_location = $_POST['office_location'] ?? '';
    $created_by = $_POST['created_by'] ?? 0;
    
    $selected_equipment = json_decode($_POST['selected_equipment'] ?? '[]', true);
    $equipment_assessments = json_decode($_POST['equipment_assessments'] ?? '[]', true);
    $clients_involved = json_decode($_POST['clients_involved'] ?? '[]', true);
    
    // Validate required fields
    $required_fields = ['assessment_date', 'assessment_type', 'client_name', 'assessor_name', 'office_name', 'office_location'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Field '$field' is required");
        }
    }
    
    if (empty($selected_equipment)) {
        throw new Exception('At least one equipment must be selected for assessment');
    }
    
    // Insert main assessment record with clients information
    $assessmentQuery = "INSERT INTO it_assessments (
        assessment_date, client_name, office_name, office_location, 
        assessment_type, assessor_name, created_by, overall_status, clients_involved
    ) VALUES (?, ?, ?, ?, ?, ?, ?, 'In Progress', ?)";
    
    // Convert clients array to JSON string for storage
    $clients_json = !empty($clients_involved) ? json_encode($clients_involved) : null;
    
    $stmt = $pdo->prepare($assessmentQuery);
    $stmt->execute([
        $assessment_date, $client_name, $office_name, $office_location,
        $assessment_type, $assessor_name, $created_by, $clients_json
    ]);
    
    $assessment_id = $pdo->lastInsertId();
    
    // Insert equipment assessment records - supporting both integrated and legacy modes
    $equipmentQuery = "INSERT INTO it_assessment_equipment (
        assessment_id, inventory_equipment_id, category, unitName, model, 
        serialNumber, propertyNumber, status, assessment_findings, 
        recommendations, status_before, status_after, estimated_cost, notes,
        image_path, pdf_path
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $equipmentStmt = $pdo->prepare($equipmentQuery);
    
    // Create uploads directory if it doesn't exist
    $upload_dir = '../../uploads/itassess/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Get current status of selected equipment for inventory integration
    $equipmentIds = implode(',', array_fill(0, count($selected_equipment), '?'));
    $statusQuery = "SELECT id, status, equipment_type, brand, model, serial_number, property_number 
                   FROM inventory_equipment WHERE id IN ($equipmentIds)";
    $statusStmt = $pdo->prepare($statusQuery);
    $statusStmt->execute($selected_equipment);
    $inventoryData = $statusStmt->fetchAll(PDO::FETCH_ASSOC);
    $inventoryByID = array_column($inventoryData, null, 'id');
    
    foreach ($equipment_assessments as $eq_assessment) {
        $equipment_id = $eq_assessment['inventory_equipment_id'] ?? $eq_assessment['equipment_id'];
        $findings = $eq_assessment['assessment_findings'] ?? '';
        $recommendations = $eq_assessment['recommendations'] ?? '';
        $current_status = $eq_assessment['status'] ?? '';
        $status_after = $eq_assessment['status_after'] ?? '';
        $status_before = $eq_assessment['status_before'] ?? '';
        $estimated_cost = $eq_assessment['estimated_cost'] ?? null;
        $notes = $eq_assessment['notes'] ?? '';
        
        // Handle file uploads for this equipment
        $image_path = null;
        $pdf_path = null;
        
        // Process image upload
        if (isset($_FILES["assessment_image_$equipment_id"]) && $_FILES["assessment_image_$equipment_id"]['error'] === UPLOAD_ERR_OK) {
            $image_file = $_FILES["assessment_image_$equipment_id"];
            $image_extension = strtolower(pathinfo($image_file['name'], PATHINFO_EXTENSION));
            $allowed_image_types = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($image_extension, $allowed_image_types)) {
                $image_filename = 'img_' . uniqid() . '_' . $image_file['name'];
                $image_path = $upload_dir . $image_filename;
                
                if (move_uploaded_file($image_file['tmp_name'], $image_path)) {
                    $image_path = $image_filename; // Store relative path
                } else {
                    $image_path = null;
                }
            }
        }
        
        // Process PDF upload
        if (isset($_FILES["assessment_pdf_$equipment_id"]) && $_FILES["assessment_pdf_$equipment_id"]['error'] === UPLOAD_ERR_OK) {
            $pdf_file = $_FILES["assessment_pdf_$equipment_id"];
            $pdf_extension = strtolower(pathinfo($pdf_file['name'], PATHINFO_EXTENSION));
            
            if ($pdf_extension === 'pdf') {
                $pdf_filename = 'pdf_' . uniqid() . '_' . $pdf_file['name'];
                $pdf_path = $upload_dir . $pdf_filename;
                
                if (move_uploaded_file($pdf_file['tmp_name'], $pdf_path)) {
                    $pdf_path = $pdf_filename; // Store relative path
                } else {
                    $pdf_path = null;
                }
            }
        }
        
        // Get inventory data for this equipment
        $inventory_item = $inventoryByID[$equipment_id] ?? null;
        
        if ($inventory_item) {
            // Integrated mode - use inventory data
            $category = $inventory_item['equipment_type'] ?? 'N/A';
            $unitName = ($inventory_item['brand'] && $inventory_item['model']) ? 
                       $inventory_item['brand'] . ' ' . $inventory_item['model'] : 
                       ($inventory_item['brand'] ?: ($inventory_item['model'] ?: 'N/A'));
            $model = $inventory_item['model'] ?? 'N/A';
            $serialNumber = $inventory_item['serial_number'] ?? 'N/A';
            $propertyNumber = $inventory_item['property_number'] ?? 'N/A';
            $inventory_status_before = $inventory_item['status'] ?? 'Unknown';
            
            // Use status_before from assessment if provided, otherwise use inventory status
            $final_status_before = $status_before ?: $inventory_status_before;
            
            // For inventory update, use the current status from assessment or status_after if provided
            $final_status_for_inventory = $status_after ?: $current_status ?: $final_status_before;
            
            // Validate that the status is valid
            $valid_statuses = ['Serviceable', 'Unserviceable', 'For Repair', 'For Disposal', 'Missing', 'Under Maintenance'];
            if (!in_array($final_status_for_inventory, $valid_statuses)) {
                $final_status_for_inventory = 'Serviceable'; // Default fallback
                error_log("Invalid status provided for equipment ID: $equipment_id, using default 'Serviceable'");
            }
            
            // Ensure we have findings, even if empty
            $findings = $findings ?: 'Assessment completed';
            $recommendations = $recommendations ?: '';
            
            $equipmentStmt->execute([
                $assessment_id, $equipment_id, $category, $unitName, $model,
                $serialNumber, $propertyNumber, $current_status, $findings,
                $recommendations, $final_status_before, $status_after, $estimated_cost, $notes,
                $image_path, $pdf_path
            ]);
            
            error_log("Assessment equipment record created for ID: $equipment_id");
            
            // Enhanced inventory equipment update with comprehensive assessment data
            $updateInventoryQuery = "UPDATE inventory_equipment SET 
                status = ?, 
                recent_assessment_date = ?, 
                assessment_conducted_by = ?,
                findings = ?,
                assessment_remarks = ?,
                assessment_attachment = ?,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = ?";
            
            // Prepare attachment info for inventory (combine image and PDF if available)
            $attachment_info = [];
            if ($image_path) {
                $attachment_info[] = "Image: " . basename($image_path);
            }
            if ($pdf_path) {
                $attachment_info[] = "PDF: " . basename($pdf_path);
            }
            $attachment_string = !empty($attachment_info) ? implode(', ', $attachment_info) : null;
            
            $updateStmt = $pdo->prepare($updateInventoryQuery);
            $updateSuccess = $updateStmt->execute([
                $final_status_for_inventory, 
                $assessment_date, 
                $assessor_name, 
                $findings, 
                $recommendations, 
                $attachment_string,
                $equipment_id
            ]);
            
            if (!$updateSuccess) {
                error_log("Warning: Failed to update inventory for equipment ID: $equipment_id - " . implode(', ', $updateStmt->errorInfo()));
            } else {
                error_log("Successfully updated inventory for equipment ID: $equipment_id with status: $final_status_for_inventory, findings: " . substr($findings, 0, 50) . "...");
            }
        } else {
            // Legacy mode - equipment data should be provided directly
            $category = $eq_assessment['category'] ?? 'N/A';
            $unitName = $eq_assessment['unitName'] ?? 'N/A';
            $model = $eq_assessment['model'] ?? 'N/A';
            $serialNumber = $eq_assessment['serialNumber'] ?? 'N/A';
            $propertyNumber = $eq_assessment['propertyNumber'] ?? 'N/A';
            $status_before = $eq_assessment['status_before'] ?? 'Serviceable';
            $final_status = $status_after ?: $current_status ?: $status_before;
            
            $equipmentStmt->execute([
                $assessment_id, null, $category, $unitName, $model,
                $serialNumber, $propertyNumber, $final_status, $findings,
                $recommendations, $status_before, $status_after, $estimated_cost, $notes,
                $image_path, $pdf_path
            ]);
        }
    }
    
    // Commit transaction
    $pdo->commit();
    
    // Log the action
    error_log("Assessment created successfully. ID: $assessment_id, Created by: " . $created_by);
    
    echo json_encode([
        'success' => true,
        'message' => 'Assessment created successfully',
        'assessment_id' => $assessment_id
    ]);
    
} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Database error in assessment_add.php: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Database error occurred',
        'error_details' => $e->getMessage(),
        'sql_error' => $e->getCode()
    ]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("General error in assessment_add.php: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage(),
        'error_type' => 'General Exception'
    ]);
}
?>

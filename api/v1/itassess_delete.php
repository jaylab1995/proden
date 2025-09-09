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

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $assessment_id = $_GET['id'] ?? '';
    
    if (empty($assessment_id)) {
        echo json_encode(['success' => false, 'message' => 'Assessment ID is required']);
        exit;
    }
    
    // Begin transaction
    $pdo->beginTransaction();
    
    // First, check if assessment exists and user has permission to delete
    $checkQuery = "SELECT id, created_by FROM it_assessments WHERE id = ?";
    $checkStmt = $pdo->prepare($checkQuery);
    $checkStmt->execute([$assessment_id]);
    $assessment = $checkStmt->fetch();
    
    if (!$assessment) {
        throw new Exception('Assessment not found');
    }
    
    // Check if user can delete (created by this user or has admin rights)
    $user_id = $_SESSION['user']['employee']['id'] ?? 0;
    if ($assessment['created_by'] != $user_id) {
        // For now, allow deletion. Add role-based checks later if needed
        error_log("User $user_id attempting to delete assessment {$assessment_id} created by {$assessment['created_by']}");
    }
    
    // Delete associated files first
    $filesQuery = "SELECT image_path, pdf_path FROM it_assessment_equipment WHERE assessment_id = ?";
    $filesStmt = $pdo->prepare($filesQuery);
    $filesStmt->execute([$assessment_id]);
    $files = $filesStmt->fetchAll();
    
    foreach ($files as $file) {
        if (!empty($file['image_path'])) {
            $imagePath = '../../uploads/itassess/' . $file['image_path'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        if (!empty($file['pdf_path'])) {
            $pdfPath = '../../uploads/itassess/' . $file['pdf_path'];
            if (file_exists($pdfPath)) {
                unlink($pdfPath);
            }
        }
    }
    
    // Delete equipment assessment records
    $deleteEquipmentQuery = "DELETE FROM it_assessment_equipment WHERE assessment_id = ?";
    $deleteEquipmentStmt = $pdo->prepare($deleteEquipmentQuery);
    $deleteEquipmentStmt->execute([$assessment_id]);
    
    // Delete main assessment record
    $deleteAssessmentQuery = "DELETE FROM it_assessments WHERE id = ?";
    $deleteAssessmentStmt = $pdo->prepare($deleteAssessmentQuery);
    $deleteAssessmentStmt->execute([$assessment_id]);
    
    // Commit transaction
    $pdo->commit();
    
    // Log the deletion
    error_log("Assessment deleted successfully. ID: $assessment_id, Deleted by: " . $user_id);
    
    echo json_encode([
        'success' => true,
        'message' => 'Assessment deleted successfully'
    ]);
    
} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Database error in itassess_delete.php: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Database error occurred',
        'error_details' => $e->getMessage()
    ]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("General error in itassess_delete.php: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}
?>

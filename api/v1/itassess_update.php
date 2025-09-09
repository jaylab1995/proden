<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../config.php';

// Set maximum file upload size
ini_set('upload_max_filesize', '10M');
ini_set('post_max_size', '12M');

// Debugging: Log POST and FILES data
file_put_contents(__DIR__ . '/../../logs/api_debug.log', print_r($_POST, true) . print_r($_FILES, true), FILE_APPEND);

try {
    // Validate request
    if (!isset($_POST['id']) || !isset($_POST['equipment_details'])) {
        throw new Exception('Missing required fields');
    }

    $id = $_POST['id'];
    $clientName = $_POST['client_name'];
    $assessmentDate = $_POST['assessment_date'];
    $officeName = $_POST['office_name'];
    $officeLocation = $_POST['office_location'];
    $equipmentDetails = json_decode($_POST['equipment_details'], true);
    $deletedFiles = json_decode($_POST['deleted_files'] ?? '[]', true);

    // Update main assessment details
    // Type casting and validation
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $clientName = isset($_POST['client_name']) ? trim((string)$_POST['client_name']) : '';
    $assessmentDate = isset($_POST['assessment_date']) ? trim((string)$_POST['assessment_date']) : '';
    $officeName = isset($_POST['office_name']) ? trim((string)$_POST['office_name']) : '';
    $officeLocation = isset($_POST['office_location']) ? trim((string)$_POST['office_location']) : '';
    $equipmentDetails = json_decode($_POST['equipment_details'] ?? '[]', true);
    $deletedFiles = json_decode($_POST['deleted_files'] ?? '[]', true);

    // Start transaction
    mysqli_begin_transaction($mysqli);
    $last_sql = null;
    $mysql_error = null;

    // Update main assessment details
    $sql = "UPDATE it_assessments SET client_name=?, assessment_date=?, office_name=?, office_location=? WHERE id=?";
    $stmt = mysqli_prepare($mysqli, $sql);
    if (!$stmt) throw new Exception('Prepare failed: ' . mysqli_error($mysqli));
    mysqli_stmt_bind_param($stmt, "ssssi", $clientName, $assessmentDate, $officeName, $officeLocation, $id);
    if (!mysqli_stmt_execute($stmt)) {
        $last_sql = $sql;
        $mysql_error = mysqli_stmt_error($stmt);
        mysqli_rollback($mysqli);
        throw new Exception('Update assessment failed: ' . $mysql_error);
    }
    mysqli_stmt_close($stmt);

    // Delete old equipment details
    $sql = "DELETE FROM it_assessment_equipment WHERE assessment_id=?";
    $stmt = mysqli_prepare($mysqli, $sql);
    if (!$stmt) throw new Exception('Prepare failed: ' . mysqli_error($mysqli));
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (!mysqli_stmt_execute($stmt)) {
        $last_sql = $sql;
        $mysql_error = mysqli_stmt_error($stmt);
        mysqli_rollback($mysqli);
        throw new Exception('Delete equipment details failed: ' . $mysql_error);
    }
    mysqli_stmt_close($stmt);

    // Insert new equipment details
    $sql = "INSERT INTO it_assessment_equipment (assessment_id, category, unit_name, model, serial_number, property_number, status, assessment) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($mysqli, $sql);
    if (!$stmt) throw new Exception('Prepare failed: ' . mysqli_error($mysqli));
    foreach ($equipmentDetails as $equipment) {
        mysqli_stmt_bind_param($stmt, "isssssss", $id, $equipment['category'], $equipment['unit_name'], $equipment['model'], $equipment['serial_number'], $equipment['property_number'], $equipment['status'], $equipment['assessment']);
        if (!mysqli_stmt_execute($stmt)) {
            $last_sql = $sql;
            $mysql_error = mysqli_stmt_error($stmt);
            mysqli_rollback($mysqli);
            throw new Exception('Insert equipment failed: ' . $mysql_error);
        }
    }
    mysqli_stmt_close($stmt);

    // Handle deleted files
    foreach ($deletedFiles as $file) {
        $filePath = __DIR__ . '/../../uploads/itassess/' . $file['name'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        $columnName = $file['type'] === 'pdf' ? 'pdf_path' : 'image_path';
        $sql = "UPDATE it_assessment_equipment SET $columnName=NULL WHERE assessment_id=?";
        $stmt = mysqli_prepare($mysqli, $sql);
        if (!$stmt) throw new Exception('Prepare failed: ' . mysqli_error($mysqli));
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (!mysqli_stmt_execute($stmt)) {
            $last_sql = $sql;
            $mysql_error = mysqli_stmt_error($stmt);
            mysqli_rollback($mysqli);
            throw new Exception('Delete file path failed: ' . $mysql_error);
        }
        mysqli_stmt_close($stmt);
    }

    // Handle file uploads
    $uploadDir = __DIR__ . '/../../uploads/itassess/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Handle PDF upload
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
        $pdfName = 'pdf_' . uniqid() . '_' . basename($_FILES['pdf_file']['name']);
        $pdfPath = $uploadDir . $pdfName;
        if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdfPath)) {
            $sql = "UPDATE it_assessment_equipment SET pdf_path = ? WHERE assessment_id = ?";
            $stmt = mysqli_prepare($mysqli, $sql);
            if (!$stmt) throw new Exception('Prepare failed: ' . mysqli_error($mysqli));
            mysqli_stmt_bind_param($stmt, "si", $pdfName, $id);
            if (!mysqli_stmt_execute($stmt)) {
                $last_sql = $sql;
                $mysql_error = mysqli_stmt_error($stmt);
                mysqli_rollback($mysqli);
                throw new Exception('Update PDF path failed: ' . $mysql_error);
            }
            mysqli_stmt_close($stmt);
        }
    }

    // Handle Image upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $imageName = 'img_' . uniqid() . '_' . basename($_FILES['image_file']['name']);
        $imagePath = $uploadDir . $imageName;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $imagePath)) {
            // Find the latest equipment row for this assessment
            $sql = "SELECT id FROM it_assessment_equipment WHERE assessment_id = ? ORDER BY id DESC LIMIT 1";
            $stmt = mysqli_prepare($mysqli, $sql);
            if (!$stmt) throw new Exception('Prepare failed: ' . mysqli_error($mysqli));
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (!mysqli_stmt_execute($stmt)) {
                $last_sql = $sql;
                $mysql_error = mysqli_stmt_error($stmt);
                mysqli_rollback($mysqli);
                throw new Exception('Find equipment row for image failed: ' . $mysql_error);
            }
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);
            if ($row) {
                $equipId = $row['id'];
                $sql = "UPDATE it_assessment_equipment SET image_path = ? WHERE id = ?";
                $stmt = mysqli_prepare($mysqli, $sql);
                if (!$stmt) throw new Exception('Prepare failed: ' . mysqli_error($mysqli));
                mysqli_stmt_bind_param($stmt, "si", $imageName, $equipId);
                if (!mysqli_stmt_execute($stmt)) {
                    $last_sql = $sql;
                    $mysql_error = mysqli_stmt_error($stmt);
                    mysqli_rollback($mysqli);
                    throw new Exception('Update image path failed: ' . $mysql_error);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }

    // Commit transaction
    mysqli_commit($mysqli);

    echo json_encode([
        'success' => true,
        'message' => 'Assessment updated successfully',
        'debug' => [
            'post' => $_POST,
            'files' => $_FILES,
            'equipment_details' => $equipmentDetails,
            'deleted_files' => $deletedFiles,
            'last_sql' => isset($last_sql) ? $last_sql : null,
            'mysql_error' => isset($mysql_error) ? $mysql_error : null,
            'image_path' => isset($imageName) ? $imageName : null
        ]
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'debug' => [
            'post' => $_POST,
            'files' => $_FILES,
            'equipment_details' => isset($equipmentDetails) ? $equipmentDetails : null,
            'deleted_files' => isset($deletedFiles) ? $deletedFiles : null,
            'last_sql' => isset($sql) ? $sql : null,
            'mysql_error' => mysqli_error($mysqli)
        ]
    ]);
}
?>

<?php
header('Content-Type: application/json');
require_once '../config.php';

try {
    $status = [
        'system_status' => 'operational',
        'timestamp' => date('Y-m-d H:i:s'),
        'checks' => []
    ];

    // Database Connection Check
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $status['checks']['database'] = ['status' => 'ok', 'message' => 'Database connected successfully'];
    } catch (Exception $e) {
        $status['checks']['database'] = ['status' => 'error', 'message' => $e->getMessage()];
        $status['system_status'] = 'degraded';
    }

    // Table Structure Check
    try {
        $tables = ['it_assessments', 'it_assessment_equipment', 'inventory_equipment'];
        foreach ($tables as $table) {
            $stmt = $pdo->query("DESCRIBE $table");
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $status['checks'][$table] = ['status' => 'ok', 'columns' => count($columns)];
        }
    } catch (Exception $e) {
        $status['checks']['tables'] = ['status' => 'error', 'message' => $e->getMessage()];
        $status['system_status'] = 'degraded';
    }

    // API Endpoints Check
    $endpoints = [
        'assessment_add.php',
        'itassess_view.php',
        'itassess_update.php',
        'itassess_delete.php',
        'inventory_add.php',
        'equipment_search.php'
    ];

    foreach ($endpoints as $endpoint) {
        $file_path = "../api/v1/$endpoint";
        if (file_exists($file_path)) {
            $status['checks'][$endpoint] = ['status' => 'ok', 'exists' => true];
        } else {
            $status['checks'][$endpoint] = ['status' => 'error', 'exists' => false];
            $status['system_status'] = 'degraded';
        }
    }

    // Check for required columns in it_assessment_equipment
    try {
        $stmt = $pdo->query("DESCRIBE it_assessment_equipment");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $required_columns = ['category', 'unitName', 'model', 'serialNumber', 'propertyNumber', 'status'];
        $missing_columns = array_diff($required_columns, $columns);
        
        if (empty($missing_columns)) {
            $status['checks']['required_columns'] = ['status' => 'ok', 'message' => 'All required columns present'];
        } else {
            $status['checks']['required_columns'] = ['status' => 'error', 'missing' => $missing_columns];
            $status['system_status'] = 'error';
        }
    } catch (Exception $e) {
        $status['checks']['required_columns'] = ['status' => 'error', 'message' => $e->getMessage()];
        $status['system_status'] = 'error';
    }

    echo json_encode($status, JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        'system_status' => 'error',
        'message' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT);
}
?>

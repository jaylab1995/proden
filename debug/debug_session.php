<?php
session_start();
require_once '../../config.php';

header('Content-Type: application/json');

try {
    // Check session
    echo json_encode([
        'session_status' => session_status(),
        'has_access_token' => isset($_SESSION['access_token']),
        'access_token_empty' => empty($_SESSION['access_token']),
        'session_data' => $_SESSION
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

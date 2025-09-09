<?php
session_start();
$_SESSION['access_token'] = 'test'; // Mock session for testing

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['equipment_id'] = '1'; // Test with equipment ID 1

// Include the fixed assessment history API
include '../../api/v1/assessment_history_fixed.php';
?>

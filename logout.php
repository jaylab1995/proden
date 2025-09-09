<?php
session_start();
require_once __DIR__ . '/config.php';

if (isset($_SESSION['access_token'])) {
    $apiUrl = $API_BASE_URL . '/token/revoke';
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $_SESSION['access_token'],
        'Accept: application/json'
    ]);
    curl_exec($ch);
    curl_close($ch);
}
session_unset();
session_destroy();
header('Location: login.php');
exit; 
<?php
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$redirect_url = isset($_POST['redirect_url']) ? sanitize($_POST['redirect_url']) : '';

if (empty($redirect_url)) {
    echo json_encode(['success' => false, 'message' => 'No redirect URL provided']);
    exit();
}

// Store the redirect URL in session
$_SESSION['redirect_after_login'] = $redirect_url;

echo json_encode(['success' => true]);
?>

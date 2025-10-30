<?php
require_once '../config/config.php';

$action = $_GET['action'] ?? '';

if ($action === 'logout') {
    $user = new User();
    $user->logout();
    header('Location: ../index.php');
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Ação inválida']);
?>
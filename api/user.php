<?php
require_once '../config/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autorizado']);
    exit;
}

$user = new User();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'record_reading':
        $mangaId = $_GET['manga'] ?? '';
        $chapterId = $_GET['chapter'] ?? '';
        $page = $_GET['page'] ?? 1;
        
        if (empty($mangaId) || empty($chapterId)) {
            http_response_code(400);
            echo json_encode(['error' => 'Dados incompletos']);
            break;
        }
        
        $result = $user->addToReadingHistory($_SESSION['user_id'], $mangaId, $chapterId, $page);
        echo json_encode(['success' => $result]);
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Ação inválida']);
}
?>
<?php
require_once '../config/config.php';

header('Content-Type: application/json');

$manga = new Manga();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'search':
        $query = $_GET['q'] ?? '';
        $limit = $_GET['limit'] ?? 20;
        $results = $manga->searchManga($query, $limit);
        echo json_encode($results);
        break;
        
    case 'get':
        $mangaId = $_GET['id'] ?? '';
        if (empty($mangaId)) {
            http_response_code(400);
            echo json_encode(['error' => 'ID do mangá não especificado']);
            break;
        }
        $mangaData = $manga->getManga($mangaId);
        echo json_encode($mangaData);
        break;
        
    case 'chapters':
        $mangaId = $_GET['id'] ?? '';
        if (empty($mangaId)) {
            http_response_code(400);
            echo json_encode(['error' => 'ID do mangá não especificado']);
            break;
        }
        $limit = $_GET['limit'] ?? 100;
        $chapters = $manga->getChapters($mangaId, $limit);
        echo json_encode($chapters);
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Ação inválida']);
}
?>
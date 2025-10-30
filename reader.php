<?php
require_once 'config/config.php';

if (!isset($_GET['manga']) || !isset($_GET['chapter'])) {
    header('Location: index.php');
    exit;
}

$mangaId = $_GET['manga'];
$chapterId = $_GET['chapter'];

$manga = new Manga();
$chapterData = $manga->getChapter($chapterId);
$mangaData = $manga->getManga($mangaId);

// Registrar leitura se usuário estiver logado
if (isset($_SESSION['user_id'])) {
    $user = new User();
    $pagesRead = $_GET['page'] ?? 1;
    $user->addToReadingHistory($_SESSION['user_id'], $mangaId, $chapterId, $pagesRead);
}

// Dados para JavaScript
$totalPages = isset($chapterData['chapter']['data']) ? count($chapterData['chapter']['data']) : 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leitor - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/anime.css">
    <link rel="stylesheet" href="assets/css/reader.css">
</head>
<body class="reader-mode">
    <div class="reader-header">
        <div class="reader-controls">
            <button id="prev-page" class="btn-control">← Anterior</button>
            <span id="page-indicator">Página <span id="current-page">1</span> de <span id="total-pages"><?php echo $totalPages; ?></span></span>
            <button id="next-page" class="btn-control">Próxima →</button>
        </div>
        <div class="reader-options">
            <select id="zoom-level">
                <option value="auto">Auto</option>
                <option value="width">Largura</option>
                <option value="height">Altura</option>
                <option value="100">100%</option>
                <option value="150">150%</option>
            </select>
            <button id="toggle-fullscreen">Tela Cheia</button>
            <a href="manga.php?id=<?php echo $mangaId; ?>" class="btn-control">Voltar ao Mangá</a>
        </div>
    </div>

    <div class="reader-container">
        <div id="pages-container">
            <?php if (isset($chapterData['chapter']) && isset($chapterData['baseUrl'])): ?>
                <?php foreach ($chapterData['chapter']['data'] as $index => $page): ?>
                    <div class="page-wrapper" data-page="<?php echo $index + 1; ?>">
                        <img src="<?php echo $chapterData['baseUrl'] . '/data/' . $chapterData['chapter']['hash'] . '/' . $page; ?>" 
                             alt="Página <?php echo $index + 1; ?>" 
                             class="manga-page"
                             loading="lazy"
                             onerror="this.style.display='none'">
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="error-message">
                    <p>Erro ao carregar o capítulo. Tente novamente mais tarde.</p>
                    <a href="manga.php?id=<?php echo $mangaId; ?>" class="btn-primary">Voltar</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const totalPages = <?php echo $totalPages; ?>;
        const mangaId = '<?php echo $mangaId; ?>';
        const chapterId = '<?php echo $chapterId; ?>';
        const userId = '<?php echo $_SESSION['user_id'] ?? ''; ?>';
    </script>
    <script src="assets/js/reader.js"></script>
</body>
</html>
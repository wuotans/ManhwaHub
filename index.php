<?php
require_once 'config/config.php';
$manga = new Manga();

// Obter mangás populares
$popularManga = $manga->getPopularManga(12);

// Obter últimas atualizações
$latestManga = $manga->getLatestUpdates(12);

// Se a API não retornar dados, usar dados de teste
if (!isset($popularManga['data']) || empty($popularManga['data'])) {
    $popularManga['data'] = $manga->getTestManga();
}
if (!isset($latestManga['data']) || empty($latestManga['data'])) {
    $latestManga['data'] = $manga->getTestManga();
}

// Obter histórico de leitura do usuário se estiver logado
$readingHistory = [];
if (isset($_SESSION['user_id'])) {
    $user = new User();
    $userData = $user->getUserData($_SESSION['user_id']);
    $readingHistory = $userData['reading_history'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Início</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/anime.css">
</head>
<body>
    <header class="anime-header">
        <div class="container">
            <div class="logo">
                <h1><a href="index.php"><?php echo SITE_NAME; ?></a></h1>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" class="active">Início</a></li>
                    <li><a href="manga.php">Biblioteca</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="profile.php">Perfil</a></li>
                        <li><a href="api/auth.php?action=logout">Sair</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Registrar</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- Banner Principal -->
        <section class="hero-banner anime-fade-in">
            <div class="hero-content">
                <h2>Descubra o Mundo dos Manhwas</h2>
                <p>Milhares de manhwas gratuitos para ler online</p>
                <div class="search-bar">
                    <form action="manga.php" method="get">
                        <input type="text" name="search" placeholder="Buscar manhwas...">
                        <button type="submit">Buscar</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Histórico de Leitura (apenas para usuários logados) -->
        <?php if (isset($_SESSION['user_id']) && !empty($readingHistory)): ?>
        <section class="reading-section anime-slide-up">
            <h2>Continue Lendo</h2>
            <div class="manga-grid">
                <?php foreach (array_slice($readingHistory, 0, 6) as $history): ?>
                <div class="manga-card">
                    <a href="reader.php?manga=<?php echo $history['manga_id']; ?>&chapter=<?php echo $history['chapter_id']; ?>">
                        <div class="manga-cover">
                            <img src="<?php echo $manga->getCoverUrl(['id' => $history['manga_id']]); ?>" alt="Cover" onerror="this.src='assets/images/default-cover.jpg'">
                            <div class="progress-bar">
                                <div class="progress" style="width: <?php echo ($history['pages_read'] / 20) * 100; ?>%"></div>
                            </div>
                        </div>
                        <div class="manga-info">
                            <h3>Manhwa ID: <?php echo substr($history['manga_id'], 0, 8); ?>...</h3>
                            <p>Capítulo <?php echo substr($history['chapter_id'], 0, 8); ?>...</p>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Mangás Populares -->
        <section class="popular-section anime-slide-up">
            <h2>Populares</h2>
            <div class="manga-grid">
                <?php if (isset($popularManga['data']) && !empty($popularManga['data'])): ?>
                    <?php foreach ($popularManga['data'] as $mangaItem): ?>
                    <div class="manga-card">
                        <a href="manga.php?id=<?php echo $mangaItem['id']; ?>">
                            <div class="manga-cover">
                                <img src="<?php echo $manga->getCoverUrl($mangaItem); ?>" 
                                     alt="<?php echo htmlspecialchars($mangaItem['attributes']['title']['en'] ?? 'Unknown Title'); ?>"
                                     onerror="this.src='assets/images/default-cover.jpg'">
                            </div>
                            <div class="manga-info">
                                <h3><?php echo htmlspecialchars($mangaItem['attributes']['title']['en'] ?? 'Unknown Title'); ?></h3>
                                <p><?php 
                                    $description = $mangaItem['attributes']['description']['en'] ?? 'No description available';
                                    echo htmlspecialchars(substr($description, 0, 100) . (strlen($description) > 100 ? '...' : ''));
                                ?></p>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <p>Nenhum mangá popular encontrado.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Últimas Atualizações -->
        <section class="updates-section anime-slide-up">
            <h2>Últimas Atualizações</h2>
            <div class="manga-grid">
                <?php if (isset($latestManga['data']) && !empty($latestManga['data'])): ?>
                    <?php foreach ($latestManga['data'] as $mangaItem): ?>
                    <div class="manga-card">
                        <a href="manga.php?id=<?php echo $mangaItem['id']; ?>">
                            <div class="manga-cover">
                                <img src="<?php echo $manga->getCoverUrl($mangaItem); ?>" 
                                     alt="<?php echo htmlspecialchars($mangaItem['attributes']['title']['en'] ?? 'Unknown Title'); ?>"
                                     onerror="this.src='assets/images/default-cover.jpg'">
                            </div>
                            <div class="manga-info">
                                <h3><?php echo htmlspecialchars($mangaItem['attributes']['title']['en'] ?? 'Unknown Title'); ?></h3>
                                <p>Atualizado recentemente</p>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <p>Nenhuma atualização recente encontrada.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="anime-footer">
        <div class="container">
            <p>&copy; 2024 <?php echo SITE_NAME; ?>. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/anime.js"></script>
</body>
</html>
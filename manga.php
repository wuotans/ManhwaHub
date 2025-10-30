<?php
require_once 'config/config.php';
$manga = new Manga();

$searchQuery = $_GET['search'] ?? '';
$mangaId = $_GET['id'] ?? '';

if ($mangaId) {
    // Página individual do mangá
    $mangaData = $manga->getManga($mangaId);
    $chapters = $manga->getChapters($mangaId);
} elseif ($searchQuery) {
    // Resultados da busca
    $searchResults = $manga->searchManga($searchQuery);
} else {
    // Biblioteca geral
    $popularManga = $manga->getPopularManga(30);
    if (empty($popularManga['data'])) {
        $popularManga['data'] = $manga->getTestManga();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php 
        if ($mangaId && isset($mangaData['data'])) {
            echo htmlspecialchars($mangaData['data']['attributes']['title']['en'] ?? 'Manhwa') . ' - ' . SITE_NAME;
        } elseif ($searchQuery) {
            echo 'Busca: ' . htmlspecialchars($searchQuery) . ' - ' . SITE_NAME;
        } else {
            echo 'Biblioteca - ' . SITE_NAME;
        }
        ?>
    </title>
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
                    <li><a href="index.php">Início</a></li>
                    <li><a href="manga.php" class="active">Biblioteca</a></li>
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
        <?php if ($mangaId && isset($mangaData['data'])): ?>
            <!-- Página individual do mangá -->
            <section class="manga-detail anime-fade-in">
                <div class="manga-header">
                    <div class="manga-cover">
                        <img src="<?php echo $manga->getCoverUrl($mangaData['data']); ?>" 
                             alt="<?php echo htmlspecialchars($mangaData['data']['attributes']['title']['en'] ?? 'Manhwa'); ?>"
                             onerror="this.src='assets/images/default-cover.jpg'">
                    </div>
                    <div class="manga-info">
                        <h1><?php echo htmlspecialchars($mangaData['data']['attributes']['title']['en'] ?? 'Título Desconhecido'); ?></h1>
                        <p class="manga-description">
                            <?php 
                            $description = $mangaData['data']['attributes']['description']['en'] ?? 'Descrição não disponível.';
                            echo nl2br(htmlspecialchars($description));
                            ?>
                        </p>
                        <div class="manga-meta">
                            <span>Status: <?php echo ucfirst($mangaData['data']['attributes']['status'] ?? 'Desconhecido'); ?></span>
                            <span>Demografia: <?php echo ucfirst($mangaData['data']['attributes']['publicationDemographic'] ?? 'Desconhecida'); ?></span>
                            <?php if (isset($mangaData['data']['attributes']['year'])): ?>
                                <span>Ano: <?php echo $mangaData['data']['attributes']['year']; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="chapters-list">
                    <h2>Capítulos</h2>
                    <?php if (isset($chapters['data']) && !empty($chapters['data'])): ?>
                        <div class="chapters-grid">
                            <?php foreach ($chapters['data'] as $chapter): ?>
                                <?php if (isset($chapter['attributes']['chapter'])): ?>
                                    <div class="chapter-item">
                                        <a href="reader.php?manga=<?php echo $mangaId; ?>&chapter=<?php echo $chapter['id']; ?>">
                                            Capítulo <?php echo $chapter['attributes']['chapter']; ?>
                                            <?php if ($chapter['attributes']['title']): ?>
                                                - <?php echo htmlspecialchars($chapter['attributes']['title']); ?>
                                            <?php endif; ?>
                                        </a>
                                        <span class="chapter-date">
                                            <?php 
                                            if (isset($chapter['attributes']['publishAt'])) {
                                                $date = new DateTime($chapter['attributes']['publishAt']);
                                                echo $date->format('d/m/Y');
                                            }
                                            ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p>Nenhum capítulo disponível no momento.</p>
                    <?php endif; ?>
                </div>
            </section>

        <?php elseif ($searchQuery): ?>
            <!-- Resultados da busca -->
            <section class="search-results anime-fade-in">
                <h2>Resultados para: "<?php echo htmlspecialchars($searchQuery); ?>"</h2>
                <?php if (isset($searchResults['data']) && !empty($searchResults['data'])): ?>
                    <div class="manga-grid">
                        <?php foreach ($searchResults['data'] as $mangaItem): ?>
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
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <p>Nenhum resultado encontrado para "<?php echo htmlspecialchars($searchQuery); ?>".</p>
                        <p>Tente buscar por termos diferentes ou explore a <a href="manga.php">biblioteca completa</a>.</p>
                    </div>
                <?php endif; ?>
            </section>

        <?php else: ?>
            <!-- Biblioteca geral -->
            <section class="library-section anime-fade-in">
                <h2>Biblioteca de Manhwas</h2>
                <div class="search-bar">
                    <form method="get">
                        <input type="text" name="search" placeholder="Buscar manhwas..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                        <button type="submit">Buscar</button>
                    </form>
                </div>
                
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
                            <p>Nenhum mangá encontrado na biblioteca.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <script src="assets/js/main.js"></script>
</body>
</html>
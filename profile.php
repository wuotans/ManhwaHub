<?php
require_once 'config/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user = new User();
$userData = $user->getUserData($_SESSION['user_id']);
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updateData = [];
    
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
        $avatarFile = $_FILES['avatar'];
        $fileName = uniqid() . '_' . $avatarFile['name'];
        $uploadPath = 'assets/images/avatars/' . $fileName;
        
        if (move_uploaded_file($avatarFile['tmp_name'], $uploadPath)) {
            $updateData['avatar'] = $fileName;
            $_SESSION['avatar'] = $fileName;
        }
    }
    
    if (isset($_FILES['banner']) && $_FILES['banner']['error'] === 0) {
        $bannerFile = $_FILES['banner'];
        $fileName = uniqid() . '_' . $bannerFile['name'];
        $uploadPath = 'assets/images/avatars/' . $fileName;
        
        if (move_uploaded_file($bannerFile['tmp_name'], $uploadPath)) {
            $updateData['banner'] = $fileName;
        }
    }
    
    if (isset($_POST['avatar_decoration'])) {
        $updateData['avatar_decoration'] = $_POST['avatar_decoration'];
    }
    
    if (!empty($updateData)) {
        if ($user->updateProfile($_SESSION['user_id'], $updateData)) {
            $userData = $user->getUserData($_SESSION['user_id']);
            $success = "Perfil atualizado com sucesso!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - <?php echo SITE_NAME; ?></title>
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
                    <li><a href="manga.php">Biblioteca</a></li>
                    <li><a href="profile.php" class="active">Perfil</a></li>
                    <li><a href="api/auth.php?action=logout">Sair</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="profile-section anime-fade-in">
            <div class="profile-banner" style="background-image: url('<?php 
                echo $userData['banner'] ? 'assets/images/avatars/' . $userData['banner'] : 'assets/images/default-banner.jpg'; 
            ?>')">
                <div class="profile-avatar">
                    <img src="assets/images/avatars/<?php echo $userData['avatar']; ?>" 
                         alt="Avatar" 
                         onerror="this.src='assets/images/default-avatar.png'">
                    <?php if ($userData['avatar_decoration']): ?>
                        <div class="avatar-decoration"><?php echo $userData['avatar_decoration']; ?></div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($userData['username']); ?></h2>
                <p>Membro desde <?php 
                    $date = $userData['created_at']->toDateTime();
                    echo $date->format('d/m/Y');
                ?></p>
            </div>

            <?php if (!empty($success)): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="profile-edit">
                <h3>Editar Perfil</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="avatar">Avatar</label>
                        <input type="file" id="avatar" name="avatar" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label for="banner">Banner (GIF suportado)</label>
                        <input type="file" id="banner" name="banner" accept="image/*,.gif">
                    </div>
                    <div class="form-group">
                        <label for="avatar_decoration">Decoração do Avatar</label>
                        <select id="avatar_decoration" name="avatar_decoration">
                            <option value="">Nenhuma</option>
                            <option value="🌟" <?php echo ($userData['avatar_decoration'] === '🌟') ? 'selected' : ''; ?>>Estrela</option>
                            <option value="🔥" <?php echo ($userData['avatar_decoration'] === '🔥') ? 'selected' : ''; ?>>Fogo</option>
                            <option value="💎" <?php echo ($userData['avatar_decoration'] === '💎') ? 'selected' : ''; ?>>Diamante</option>
                            <option value="👑" <?php echo ($userData['avatar_decoration'] === '👑') ? 'selected' : ''; ?>>Coroa</option>
                            <option value="⚡" <?php echo ($userData['avatar_decoration'] === '⚡') ? 'selected' : ''; ?>>Raio</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Salvar Alterações</button>
                </form>
            </div>

            <div class="reading-history">
                <h3>Histórico de Leitura</h3>
                <div class="history-list">
                    <?php if (!empty($userData['reading_history'])): ?>
                        <?php foreach (array_reverse($userData['reading_history']) as $history): ?>
                            <div class="history-item">
                                <span><strong>Manhwa:</strong> <?php echo substr($history['manga_id'], 0, 12); ?>...</span>
                                <span><strong>Capítulo:</strong> <?php echo substr($history['chapter_id'], 0, 12); ?>...</span>
                                <span><strong>Páginas lidas:</strong> <?php echo $history['pages_read']; ?></span>
                                <span><strong>Última leitura:</strong> <?php 
                                    $date = $history['last_read']->toDateTime();
                                    echo $date->format('d/m/Y H:i');
                                ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Nenhum histórico de leitura encontrado.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <script src="assets/js/main.js"></script>
</body>
</html>
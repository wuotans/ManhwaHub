<?php
require_once 'vendor/autoload.php';

use MongoDB\Client;
use MongoDB\Driver\Exception\Exception as MongoDBException;

// Configurações
$dbHost = 'mongodb://localhost:27017';
$dbName = 'manhwa_site';

echo "<!DOCTYPE html>
<html lang='pt-BR'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Instalação - ManhwaHub</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: #ffffff;
            margin: 0;
            padding: 2rem;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        h1 {
            color: #e94560;
            text-align: center;
            margin-bottom: 2rem;
        }
        .step {
            background: rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-radius: 10px;
            border-left: 4px solid #e94560;
        }
        .success {
            color: #4CAF50;
            font-weight: bold;
        }
        .error {
            color: #e94560;
            font-weight: bold;
        }
        .warning {
            color: #ff9800;
            font-weight: bold;
        }
        pre {
            background: rgba(0, 0, 0, 0.3);
            padding: 1rem;
            border-radius: 5px;
            overflow-x: auto;
        }
        .btn {
            background: #e94560;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            margin: 0.5rem;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: #ff6b81;
        }
        .btn-container {
            text-align: center;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🛠️ Instalação do ManhwaHub</h1>";

try {
    echo "<div class='step'>";
    echo "<h2>📋 Verificando Pré-requisitos</h2>";
    
    // Verificar PHP
    if (version_compare(PHP_VERSION, '7.4.0') >= 0) {
        echo "<p class='success'>✅ PHP " . PHP_VERSION . " (OK)</p>";
    } else {
        echo "<p class='error'>❌ PHP " . PHP_VERSION . " - Versão 7.4 ou superior necessária</p>";
    }
    
    // Verificar extensão MongoDB
    if (extension_loaded('mongodb')) {
        echo "<p class='success'>✅ Extensão MongoDB (OK)</p>";
    } else {
        echo "<p class='error'>❌ Extensão MongoDB não encontrada</p>";
        echo "<p class='warning'>Execute: <code>pecl install mongodb</code> ou <code>sudo apt install php-mongodb</code></p>";
    }
    
    // Verificar Composer
    if (file_exists('vendor/autoload.php')) {
        echo "<p class='success'>✅ Composer dependencies (OK)</p>";
    } else {
        echo "<p class='error'>❌ Dependências do Composer não encontradas</p>";
        echo "<p class='warning'>Execute: <code>composer install</code></p>";
    }
    
    echo "</div>";

    echo "<div class='step'>";
    echo "<h2>🗄️ Configurando Banco de Dados</h2>";
    
    // Tentar conexão com MongoDB
    $client = new Client($dbHost);
    $client->listDatabases(); // Testa a conexão
    
    echo "<p class='success'>✅ Conexão com MongoDB estabelecida</p>";
    
    // Selecionar/Criar banco de dados
    $db = $client->selectDatabase($dbName);
    echo "<p class='success'>✅ Banco de dados '$dbName' selecionado</p>";
    
    // Criar coleção de usuários
    $db->createCollection('users');
    echo "<p class='success'>✅ Coleção 'users' criada</p>";
    
    // Criar índices
    $db->users->createIndex(['email' => 1], ['unique' => true]);
    $db->users->createIndex(['username' => 1], ['unique' => true]);
    echo "<p class='success'>✅ Índices criados</p>";
    
    echo "</div>";

    echo "<div class='step'>";
    echo "<h2>📁 Configurando Diretórios</h2>";
    
    // Criar diretórios necessários
    $directories = [
        'assets/images/avatars',
        'assets/images/covers',
        'api',
        'classes',
        'config'
    ];
    
    foreach ($directories as $dir) {
        if (!file_exists($dir)) {
            if (mkdir($dir, 0755, true)) {
                echo "<p class='success'>✅ Diretório '$dir' criado</p>";
            } else {
                echo "<p class='error'>❌ Erro ao criar diretório '$dir'</p>";
            }
        } else {
            echo "<p class='success'>✅ Diretório '$dir' já existe</p>";
        }
    }
    
    // Verificar permissões de escrita
    $writableDirs = ['assets/images/avatars', 'assets/images/covers'];
    foreach ($writableDirs as $dir) {
        if (is_writable($dir)) {
            echo "<p class='success'>✅ Diretório '$dir' tem permissão de escrita</p>";
        } else {
            echo "<p class='error'>❌ Diretório '$dir' não tem permissão de escrita</p>";
            echo "<p class='warning'>Execute: <code>chmod 755 $dir</code></p>";
        }
    }
    
    echo "</div>";

    echo "<div class='step'>";
    echo "<h2>⚙️ Criando Arquivo de Configuração</h2>";
    
    $configContent = "<?php
// Configurações do site
define('SITE_NAME', 'ManhwaHub');
define('SITE_URL', 'http://localhost/manhwa-site');

// Configurações do MongoDB
define('DB_HOST', '$dbHost');
define('DB_NAME', '$dbName');

// Configurações da API MangaDex
define('MANGA_DEX_API', 'https://api.mangadex.org');

// Iniciar sessão
session_start();

// Autoloader para classes
spl_autoload_register(function (\$class_name) {
    include 'classes/' . \$class_name . '.php';
});
?>";

    if (file_put_contents('config/config.php', $configContent)) {
        echo "<p class='success'>✅ Arquivo config/config.php criado</p>";
    } else {
        echo "<p class='error'>❌ Erro ao criar config/config.php</p>";
    }
    
    echo "</div>";

    echo "<div class='step'>";
    echo "<h2>👤 Criando Usuário Admin (Opcional)</h2>";
    
    // Criar usuário admin padrão
    $userData = [
        'username' => 'admin',
        'email' => 'admin@manhwahub.com',
        'password' => password_hash('admin123', PASSWORD_DEFAULT),
        'avatar' => 'default.png',
        'banner' => null,
        'avatar_decoration' => '👑',
        'reading_history' => [],
        'currently_reading' => [],
        'is_admin' => true,
        'created_at' => new MongoDB\BSON\UTCDateTime()
    ];
    
    try {
        $db->users->insertOne($userData);
        echo "<p class='success'>✅ Usuário admin criado</p>";
        echo "<p><strong>Email:</strong> admin@manhwahub.com</p>";
        echo "<p><strong>Senha:</strong> admin123</p>";
        echo "<p class='warning'>⚠️ Altere a senha após o primeiro login!</p>";
    } catch (MongoDBException $e) {
        echo "<p class='warning'>⚠️ Usuário admin já existe ou erro ao criar: " . $e->getMessage() . "</p>";
    }
    
    echo "</div>";

    echo "<div class='step'>";
    echo "<h2>🎉 Instalação Concluída!</h2>";
    echo "<p class='success'>✅ O ManhwaHub foi instalado com sucesso!</p>";
    echo "<p>Agora você pode:</p>";
    echo "<ul>
        <li>🌐 Acessar o site principal</li>
        <li>👤 Fazer login com o usuário admin</li>
        <li>📚 Explorar a biblioteca de manhwas</li>
        <li>⚙️ Personalizar as configurações</li>
    </ul>";
    echo "</div>";

} catch (MongoDBException $e) {
    echo "<div class='step'>";
    echo "<h2>❌ Erro na Instalação</h2>";
    echo "<p class='error'>Erro MongoDB: " . $e->getMessage() . "</p>";
    echo "<p>Verifique se:</p>";
    echo "<ul>
        <li>✅ O MongoDB está instalado e rodando</li>
        <li>✅ O serviço MongoDB está ativo</li>
        <li>✅ A string de conexão está correta</li>
        <li>✅ As portas estão acessíveis</li>
    </ul>";
    echo "<pre>sudo systemctl start mongod  # Linux
net start MongoDB           # Windows
brew services start mongodb/brew/mongodb-community  # macOS</pre>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='step'>";
    echo "<h2>❌ Erro na Instalação</h2>";
    echo "<p class='error'>Erro: " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<div class='btn-container'>
    <a href='index.php' class='btn'>🚀 Acessar o Site</a>
    <a href='login.php' class='btn'>👤 Fazer Login</a>
</div>";

echo "</div></body></html>";
?>
<?php
// Configurações do site
define('SITE_NAME', 'ManhwaHub');
define('SITE_URL', 'http://localhost:8000');

// Configurações do MongoDB
define('DB_HOST', 'mongodb://localhost:27017');
define('DB_NAME', 'manhwa_site');

// Configurações da API MangaDex
define('MANGA_DEX_API', 'https://api.mangadex.org');

// Iniciar sessão
session_start();

// Autoloader para classes
spl_autoload_register(function ($class_name) {
    $file = 'classes/' . $class_name . '.php';
    if (file_exists($file)) {
        include $file;
    }
});

// Timezone
date_default_timezone_set('America/Sao_Paulo');
?>
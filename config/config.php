<?php
// ============================================
// CONFIGURAÇÕES DO SISTEMA
// ============================================

// Configurações do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configurações do Site
define('SITE_NAME', 'TechStore');
define('SITE_URL', 'http://localhost/TechAcademy4');
define('BASE_PATH', __DIR__ . '/..');

// Configurações de Sessão
define('SESSION_TIMEOUT', 3600); // 1 hora

// Configurações de Upload
define('UPLOAD_DIR', BASE_PATH . '/public/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Modo de Desenvolvimento
define('DEBUG_MODE', true);

// Configurar timezone
date_default_timezone_set('America/Sao_Paulo');

// Configurar exibição de erros
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Iniciar sessão se ainda não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

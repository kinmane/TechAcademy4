<?php
// ============================================
// FUNÇÕES AUXILIARES
// ============================================

// Redirecionar para outra página
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Sanitizar dados de entrada
function sanitize($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = sanitize($value);
        }
        return $data;
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Formatar preço
function formatPrice($price) {
    return 'R$ ' . number_format($price, 2, ',', '.');
}

// Formatar data
function formatDate($date, $format = 'd/m/Y H:i') {
    return date($format, strtotime($date));
}

// Gerar mensagem de sucesso
function setSuccess($message) {
    $_SESSION['success'] = $message;
}

// Gerar mensagem de erro
function setError($message) {
    $_SESSION['error'] = $message;
}

// Obter e limpar mensagem de sucesso
function getSuccess() {
    if (isset($_SESSION['success'])) {
        $message = $_SESSION['success'];
        unset($_SESSION['success']);
        return $message;
    }
    return null;
}

// Obter e limpar mensagem de erro
function getError() {
    if (isset($_SESSION['error'])) {
        $message = $_SESSION['error'];
        unset($_SESSION['error']);
        return $message;
    }
    return null;
}

// Fazer upload de imagem
function uploadImage($file, $directory = 'products') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        return null;
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return null;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $uploadPath = UPLOAD_DIR . $directory . '/';
    
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }
    
    $destination = $uploadPath . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $directory . '/' . $filename;
    }
    
    return null;
}

// Deletar imagem
function deleteImage($imagePath) {
    if ($imagePath && file_exists(UPLOAD_DIR . $imagePath)) {
        return unlink(UPLOAD_DIR . $imagePath);
    }
    return false;
}

// Gerar slug
function generateSlug($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}

// Validar CPF
function validateCPF($cpf) {
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    
    if (strlen($cpf) != 11 || preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }
    
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }
    return true;
}

// Truncar texto
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . $suffix;
    }
    return $text;
}

// Obter URL completa
function url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

// Obter URL de asset
function asset($path) {
    return SITE_URL . '/public/assets/' . ltrim($path, '/');
}

// Obter URL de upload
function upload($path) {
    return SITE_URL . '/public/uploads/' . ltrim($path, '/');
}

// Verificar se é POST
function isPost() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// Verificar se é GET
function isGet() {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

// Obter valor de $_POST com fallback
function post($key, $default = null) {
    return $_POST[$key] ?? $default;
}

// Obter valor de $_GET com fallback
function get($key, $default = null) {
    return $_GET[$key] ?? $default;
}

// Gerar token CSRF
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verificar token CSRF
function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Printar e morrer (debug)
function dd($data) {
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}

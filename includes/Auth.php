<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';

// ============================================
// CLASSE DE AUTENTICAÇÃO
// ============================================

class Auth {
    
    // Fazer login
    public static function login($email, $senha) {
        $userModel = new User();
        $user = $userModel->login($email, $senha);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_tipo'] = $user['tipo'];
            $_SESSION['last_activity'] = time();
            
            return true;
        }
        
        return false;
    }
    
    // Fazer logout
    public static function logout() {
        session_unset();
        session_destroy();
        return true;
    }
    
    // Verificar se está logado
    public static function check() {
        if (isset($_SESSION['user_id'])) {
            // Verificar timeout da sessão
            if (isset($_SESSION['last_activity']) && 
                (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
                self::logout();
                return false;
            }
            
            $_SESSION['last_activity'] = time();
            return true;
        }
        return false;
    }
    
    // Obter usuário logado
    public static function user() {
        if (self::check()) {
            return [
                'id' => $_SESSION['user_id'],
                'nome' => $_SESSION['user_nome'],
                'email' => $_SESSION['user_email'],
                'tipo' => $_SESSION['user_tipo']
            ];
        }
        return null;
    }
    
    // Obter ID do usuário logado
    public static function id() {
        return self::check() ? $_SESSION['user_id'] : null;
    }
    
    // Verificar se é admin
    public static function isAdmin() {
        return self::check() && $_SESSION['user_tipo'] === 'admin';
    }
    
    // Verificar se é cliente
    public static function isCliente() {
        return self::check() && $_SESSION['user_tipo'] === 'cliente';
    }
    
    // Requerer login
    public static function requireLogin() {
        if (!self::check()) {
            header('Location: ' . SITE_URL . '/public/login.php');
            exit;
        }
    }
    
    // Requerer admin
    public static function requireAdmin() {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('Location: ' . SITE_URL . '/public/index.php');
            exit;
        }
    }
}

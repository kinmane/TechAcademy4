<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';

// ============================================
// MODEL: User (Usuário)
// ============================================

class User {
    private $db;
    private $table = 'usuarios';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Criar novo usuário
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (nome, email, senha, tipo, telefone, endereco) 
                VALUES (:nome, :email, :senha, :tipo, :telefone, :endereco)";
        
        $params = [
            ':nome' => $data['nome'],
            ':email' => $data['email'],
            ':senha' => password_hash($data['senha'], PASSWORD_DEFAULT),
            ':tipo' => $data['tipo'] ?? 'cliente',
            ':telefone' => $data['telefone'] ?? null,
            ':endereco' => $data['endereco'] ?? null
        ];
        
        return $this->db->insert($sql, $params);
    }
    
    // Buscar usuário por ID
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id AND ativo = 1";
        return $this->db->selectOne($sql, [':id' => $id]);
    }
    
    // Buscar usuário por email
    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email AND ativo = 1";
        return $this->db->selectOne($sql, [':email' => $email]);
    }
    
    // Listar todos os usuários
    public function getAll($tipo = null) {
        $sql = "SELECT id, nome, email, tipo, telefone, created_at FROM {$this->table} WHERE ativo = 1";
        $params = [];
        
        if ($tipo) {
            $sql .= " AND tipo = :tipo";
            $params[':tipo'] = $tipo;
        }
        
        $sql .= " ORDER BY created_at DESC";
        return $this->db->select($sql, $params);
    }
    
    // Atualizar usuário
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} 
                SET nome = :nome, email = :email, telefone = :telefone, endereco = :endereco
                WHERE id = :id";
        
        $params = [
            ':id' => $id,
            ':nome' => $data['nome'],
            ':email' => $data['email'],
            ':telefone' => $data['telefone'] ?? null,
            ':endereco' => $data['endereco'] ?? null
        ];
        
        return $this->db->update($sql, $params);
    }
    
    // Atualizar senha
    public function updatePassword($id, $novaSenha) {
        $sql = "UPDATE {$this->table} SET senha = :senha WHERE id = :id";
        $params = [
            ':id' => $id,
            ':senha' => password_hash($novaSenha, PASSWORD_DEFAULT)
        ];
        return $this->db->update($sql, $params);
    }
    
    // Deletar usuário (soft delete)
    public function delete($id) {
        $sql = "UPDATE {$this->table} SET ativo = 0 WHERE id = :id";
        return $this->db->update($sql, [':id' => $id]);
    }
    
    // Validar login
    public function login($email, $senha) {
        $user = $this->findByEmail($email);
        
        if ($user && password_verify($senha, $user['senha'])) {
            return $user;
        }
        
        return false;
    }
    
    // Verificar se é admin
    public function isAdmin($id) {
        $user = $this->findById($id);
        return $user && $user['tipo'] === 'admin';
    }
    
    // Validar dados do usuário
    public function validate($data, $isUpdate = false) {
        $errors = [];
        
        if (empty($data['nome']) || strlen($data['nome']) < 3) {
            $errors[] = "Nome deve ter pelo menos 3 caracteres";
        }
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email inválido";
        }
        
        if (!$isUpdate && (empty($data['senha']) || strlen($data['senha']) < 6)) {
            $errors[] = "Senha deve ter pelo menos 6 caracteres";
        }
        
        // Verificar se email já existe
        if (!$isUpdate || (isset($data['email_original']) && $data['email'] !== $data['email_original'])) {
            $existingUser = $this->findByEmail($data['email']);
            if ($existingUser) {
                $errors[] = "Email já cadastrado";
            }
        }
        
        return $errors;
    }
    
    // Contar total de usuários
    public function count($tipo = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE ativo = 1";
        $params = [];
        
        if ($tipo) {
            $sql .= " AND tipo = :tipo";
            $params[':tipo'] = $tipo;
        }
        
        $result = $this->db->selectOne($sql, $params);
        return $result['total'] ?? 0;
    }
}

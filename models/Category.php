<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';

// ============================================
// MODEL: Category (Categoria)
// ============================================

class Category {
    private $db;
    private $table = 'categorias';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Criar nova categoria
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (nome, descricao, ativa) 
                VALUES (:nome, :descricao, :ativa)";
        
        $params = [
            ':nome' => $data['nome'],
            ':descricao' => $data['descricao'] ?? null,
            ':ativa' => $data['ativa'] ?? 1
        ];
        
        return $this->db->insert($sql, $params);
    }
    
    // Buscar categoria por ID
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        return $this->db->selectOne($sql, [':id' => $id]);
    }
    
    // Listar todas as categorias
    public function getAll($ativa = null) {
        $sql = "SELECT c.*, COUNT(p.id) as total_produtos 
                FROM {$this->table} c
                LEFT JOIN produtos p ON c.id = p.categoria_id AND p.ativo = 1
                WHERE 1=1";
        $params = [];
        
        if ($ativa !== null) {
            $sql .= " AND c.ativa = :ativa";
            $params[':ativa'] = $ativa;
        }
        
        $sql .= " GROUP BY c.id ORDER BY c.nome ASC";
        return $this->db->select($sql, $params);
    }
    
    // Atualizar categoria
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} 
                SET nome = :nome, descricao = :descricao, ativa = :ativa
                WHERE id = :id";
        
        $params = [
            ':id' => $id,
            ':nome' => $data['nome'],
            ':descricao' => $data['descricao'] ?? null,
            ':ativa' => $data['ativa'] ?? 1
        ];
        
        return $this->db->update($sql, $params);
    }
    
    // Deletar categoria (soft delete)
    public function delete($id) {
        $sql = "UPDATE {$this->table} SET ativa = 0 WHERE id = :id";
        return $this->db->update($sql, [':id' => $id]);
    }
    
    // Validar dados da categoria
    public function validate($data) {
        $errors = [];
        
        if (empty($data['nome']) || strlen($data['nome']) < 3) {
            $errors[] = "Nome deve ter pelo menos 3 caracteres";
        }
        
        return $errors;
    }
    
    // Contar total de categorias
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE ativa = 1";
        $result = $this->db->selectOne($sql);
        return $result['total'] ?? 0;
    }
}

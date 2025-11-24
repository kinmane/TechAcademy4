<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';

// ============================================
// MODEL: Product (Produto)
// ============================================

class Product {
    private $db;
    private $table = 'produtos';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Criar novo produto
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (nome, descricao, preco, estoque, categoria_id, imagem, ativo) 
                VALUES (:nome, :descricao, :preco, :estoque, :categoria_id, :imagem, :ativo)";
        
        $params = [
            ':nome' => $data['nome'],
            ':descricao' => $data['descricao'] ?? null,
            ':preco' => $data['preco'],
            ':estoque' => $data['estoque'] ?? 0,
            ':categoria_id' => $data['categoria_id'] ?? null,
            ':imagem' => $data['imagem'] ?? null,
            ':ativo' => $data['ativo'] ?? 1
        ];
        
        return $this->db->insert($sql, $params);
    }
    
    // Buscar produto por ID
    public function findById($id) {
        $sql = "SELECT p.*, c.nome as categoria_nome 
                FROM {$this->table} p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.id = :id";
        return $this->db->selectOne($sql, [':id' => $id]);
    }
    
    // Listar todos os produtos
    public function getAll($filters = []) {
        $sql = "SELECT p.*, c.nome as categoria_nome 
                FROM {$this->table} p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE 1=1";
        $params = [];
        
        if (isset($filters['ativo'])) {
            $sql .= " AND p.ativo = :ativo";
            $params[':ativo'] = $filters['ativo'];
        }
        
        if (isset($filters['categoria_id'])) {
            $sql .= " AND p.categoria_id = :categoria_id";
            $params[':categoria_id'] = $filters['categoria_id'];
        }
        
        if (isset($filters['search'])) {
            $sql .= " AND (p.nome LIKE :search OR p.descricao LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        if (isset($filters['min_preco'])) {
            $sql .= " AND p.preco >= :min_preco";
            $params[':min_preco'] = $filters['min_preco'];
        }
        
        if (isset($filters['max_preco'])) {
            $sql .= " AND p.preco <= :max_preco";
            $params[':max_preco'] = $filters['max_preco'];
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        if (isset($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }
        
        return $this->db->select($sql, $params);
    }
    
    // Buscar produtos por categoria
    public function getByCategory($categoriaId) {
        return $this->getAll(['categoria_id' => $categoriaId, 'ativo' => 1]);
    }
    
    // Buscar produtos em destaque (mais vendidos ou recentes)
    public function getFeatured($limit = 8) {
        return $this->getAll(['ativo' => 1, 'limit' => $limit]);
    }
    
    // Atualizar produto
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} 
                SET nome = :nome, descricao = :descricao, preco = :preco, 
                    estoque = :estoque, categoria_id = :categoria_id, ativo = :ativo";
        
        $params = [
            ':id' => $id,
            ':nome' => $data['nome'],
            ':descricao' => $data['descricao'] ?? null,
            ':preco' => $data['preco'],
            ':estoque' => $data['estoque'],
            ':categoria_id' => $data['categoria_id'] ?? null,
            ':ativo' => $data['ativo'] ?? 1
        ];
        
        if (isset($data['imagem'])) {
            $sql .= ", imagem = :imagem";
            $params[':imagem'] = $data['imagem'];
        }
        
        $sql .= " WHERE id = :id";
        
        return $this->db->update($sql, $params);
    }
    
    // Atualizar estoque
    public function updateStock($id, $quantidade) {
        $sql = "UPDATE {$this->table} SET estoque = estoque + :quantidade WHERE id = :id";
        return $this->db->update($sql, [':id' => $id, ':quantidade' => $quantidade]);
    }
    
    // Deletar produto (soft delete)
    public function delete($id) {
        $sql = "UPDATE {$this->table} SET ativo = 0 WHERE id = :id";
        return $this->db->update($sql, [':id' => $id]);
    }
    
    // Verificar disponibilidade de estoque
    public function checkStock($id, $quantidade) {
        $sql = "SELECT verificar_estoque(:produto_id, :quantidade) as disponivel";
        $result = $this->db->selectOne($sql, [
            ':produto_id' => $id,
            ':quantidade' => $quantidade
        ]);
        return $result['disponivel'] == 1;
    }
    
    // Validar dados do produto
    public function validate($data) {
        $errors = [];
        
        if (empty($data['nome']) || strlen($data['nome']) < 3) {
            $errors[] = "Nome deve ter pelo menos 3 caracteres";
        }
        
        if (!isset($data['preco']) || $data['preco'] <= 0) {
            $errors[] = "Preço deve ser maior que zero";
        }
        
        if (!isset($data['estoque']) || $data['estoque'] < 0) {
            $errors[] = "Estoque não pode ser negativo";
        }
        
        return $errors;
    }
    
    // Contar total de produtos
    public function count($ativo = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];
        
        if ($ativo !== null) {
            $sql .= " WHERE ativo = :ativo";
            $params[':ativo'] = $ativo;
        }
        
        $result = $this->db->selectOne($sql, $params);
        return $result['total'] ?? 0;
    }
    
    // Produtos com estoque baixo
    public function getLowStock($threshold = 10) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE ativo = 1 AND estoque <= :threshold 
                ORDER BY estoque ASC";
        return $this->db->select($sql, [':threshold' => $threshold]);
    }
}

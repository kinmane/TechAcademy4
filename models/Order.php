<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';

// ============================================
// MODEL: Order (Pedido)
// ============================================

class Order {
    private $db;
    private $table = 'pedidos';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Criar novo pedido
    public function create($usuarioId, $total, $enderecoEntrega, $itens) {
        try {
            $this->db->beginTransaction();
            
            // Inserir pedido
            $sql = "INSERT INTO {$this->table} (usuario_id, total, endereco_entrega, status) 
                    VALUES (:usuario_id, :total, :endereco_entrega, 'pendente')";
            
            $pedidoId = $this->db->insert($sql, [
                ':usuario_id' => $usuarioId,
                ':total' => $total,
                ':endereco_entrega' => $enderecoEntrega
            ]);
            
            if (!$pedidoId) {
                throw new Exception("Erro ao criar pedido");
            }
            
            // Inserir itens do pedido
            $sqlItem = "INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario, subtotal) 
                        VALUES (:pedido_id, :produto_id, :quantidade, :preco_unitario, :subtotal)";
            
            foreach ($itens as $item) {
                $subtotal = $item['quantidade'] * $item['preco_unitario'];
                
                $this->db->insert($sqlItem, [
                    ':pedido_id' => $pedidoId,
                    ':produto_id' => $item['produto_id'],
                    ':quantidade' => $item['quantidade'],
                    ':preco_unitario' => $item['preco_unitario'],
                    ':subtotal' => $subtotal
                ]);
                
                // Atualizar estoque do produto
                $sqlEstoque = "UPDATE produtos SET estoque = estoque - :quantidade WHERE id = :produto_id";
                $this->db->update($sqlEstoque, [
                    ':quantidade' => $item['quantidade'],
                    ':produto_id' => $item['produto_id']
                ]);
            }
            
            $this->db->commit();
            return $pedidoId;
            
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Erro ao criar pedido: " . $e->getMessage());
            return false;
        }
    }
    
    // Buscar pedido por ID
    public function findById($id) {
        $sql = "SELECT p.*, u.nome as cliente_nome, u.email as cliente_email
                FROM {$this->table} p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.id = :id";
        return $this->db->selectOne($sql, [':id' => $id]);
    }
    
    // Buscar itens do pedido
    public function getItems($pedidoId) {
        $sql = "SELECT ip.*, pr.nome as produto_nome, pr.imagem as produto_imagem
                FROM itens_pedido ip
                INNER JOIN produtos pr ON ip.produto_id = pr.id
                WHERE ip.pedido_id = :pedido_id";
        return $this->db->select($sql, [':pedido_id' => $pedidoId]);
    }
    
    // Listar pedidos
    public function getAll($filters = []) {
        $sql = "SELECT p.*, u.nome as cliente_nome 
                FROM {$this->table} p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                WHERE 1=1";
        $params = [];
        
        if (isset($filters['usuario_id'])) {
            $sql .= " AND p.usuario_id = :usuario_id";
            $params[':usuario_id'] = $filters['usuario_id'];
        }
        
        if (isset($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $filters['status'];
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        if (isset($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }
        
        return $this->db->select($sql, $params);
    }
    
    // Atualizar status do pedido
    public function updateStatus($id, $status) {
        $sql = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        return $this->db->update($sql, [':id' => $id, ':status' => $status]);
    }
    
    // Contar pedidos
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if (isset($filters['status'])) {
            $sql .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }
        
        if (isset($filters['usuario_id'])) {
            $sql .= " AND usuario_id = :usuario_id";
            $params[':usuario_id'] = $filters['usuario_id'];
        }
        
        $result = $this->db->selectOne($sql, $params);
        return $result['total'] ?? 0;
    }
    
    // Total de vendas
    public function getTotalSales($periodo = null) {
        $sql = "SELECT SUM(total) as total_vendas FROM {$this->table} 
                WHERE status != 'cancelado'";
        $params = [];
        
        if ($periodo) {
            $sql .= " AND created_at >= DATE_SUB(NOW(), INTERVAL :periodo DAY)";
            $params[':periodo'] = $periodo;
        }
        
        $result = $this->db->selectOne($sql, $params);
        return $result['total_vendas'] ?? 0;
    }
    
    // Pedidos recentes
    public function getRecent($limit = 10) {
        return $this->getAll(['limit' => $limit]);
    }
}

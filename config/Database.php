<?php
// ============================================
// CLASSE DE CONEXÃO COM BANCO DE DADOS (PDO)
// ============================================

class Database {
    private static $instance = null;
    private $connection;
    
    // Construtor privado (Singleton Pattern)
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            $this->handleError($e);
        }
    }
    
    // Obter instância única da classe (Singleton)
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    // Obter a conexão PDO
    public function getConnection() {
        return $this->connection;
    }
    
    // Executar query com prepared statements
    public function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            $this->handleError($e);
            return false;
        }
    }
    
    // SELECT com retorno de múltiplos registros
    public function select($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->fetchAll() : [];
    }
    
    // SELECT com retorno de um único registro
    public function selectOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->fetch() : null;
    }
    
    // INSERT com retorno do último ID inserido
    public function insert($sql, $params = []) {
        if ($this->query($sql, $params)) {
            return $this->connection->lastInsertId();
        }
        return false;
    }
    
    // UPDATE com retorno do número de linhas afetadas
    public function update($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->rowCount() : 0;
    }
    
    // DELETE com retorno do número de linhas afetadas
    public function delete($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->rowCount() : 0;
    }
    
    // Iniciar transação
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }
    
    // Confirmar transação
    public function commit() {
        return $this->connection->commit();
    }
    
    // Reverter transação
    public function rollback() {
        return $this->connection->rollBack();
    }
    
    // Verificar se está em transação
    public function inTransaction() {
        return $this->connection->inTransaction();
    }
    
    // Tratamento de erros
    private function handleError($e) {
        if (DEBUG_MODE) {
            die("Erro no banco de dados: " . $e->getMessage());
        } else {
            error_log("Database Error: " . $e->getMessage());
            die("Ocorreu um erro. Por favor, tente novamente mais tarde.");
        }
    }
    
    // Prevenir clonagem
    private function __clone() {}
    
    // Prevenir unserialize
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

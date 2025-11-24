-- ============================================
-- BANCO DE DADOS E-COMMERCE - TechAcademy4
-- ============================================

-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_db;

-- ============================================
-- TABELA: categorias
-- ============================================
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    descricao TEXT,
    ativa BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nome (nome),
    INDEX idx_ativa (ativa)
) ENGINE=InnoDB;

-- ============================================
-- TABELA: produtos
-- ============================================
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10, 2) NOT NULL,
    estoque INT NOT NULL DEFAULT 0,
    categoria_id INT,
    imagem VARCHAR(255),
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    INDEX idx_nome (nome),
    INDEX idx_categoria (categoria_id),
    INDEX idx_ativo (ativo),
    INDEX idx_preco (preco)
) ENGINE=InnoDB;

-- ============================================
-- TABELA: usuarios
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'cliente') DEFAULT 'cliente',
    telefone VARCHAR(20),
    endereco TEXT,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB;

-- ============================================
-- TABELA: pedidos
-- ============================================
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status ENUM('pendente', 'processando', 'enviado', 'entregue', 'cancelado') DEFAULT 'pendente',
    endereco_entrega TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- ============================================
-- TABELA: itens_pedido
-- ============================================
CREATE TABLE IF NOT EXISTS itens_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE RESTRICT,
    INDEX idx_pedido (pedido_id),
    INDEX idx_produto (produto_id)
) ENGINE=InnoDB;

-- ============================================
-- TABELA: auditoria_produtos (para trigger)
-- ============================================
CREATE TABLE IF NOT EXISTS auditoria_produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    acao ENUM('INSERT', 'UPDATE', 'DELETE'),
    valor_antigo TEXT,
    valor_novo TEXT,
    usuario VARCHAR(100),
    data_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_produto (produto_id),
    INDEX idx_data (data_hora)
) ENGINE=InnoDB;

-- ============================================
-- TRIGGER: Auditoria de alteração de valor
-- ============================================
DELIMITER $$

CREATE TRIGGER trg_auditoria_produto_update
AFTER UPDATE ON produtos
FOR EACH ROW
BEGIN
    IF OLD.preco != NEW.preco THEN
        INSERT INTO auditoria_produtos (produto_id, acao, valor_antigo, valor_novo, usuario)
        VALUES (
            NEW.id,
            'UPDATE',
            CONCAT('Preço: R$ ', OLD.preco, ' | Estoque: ', OLD.estoque),
            CONCAT('Preço: R$ ', NEW.preco, ' | Estoque: ', NEW.estoque),
            USER()
        );
    END IF;
END$$

DELIMITER ;

-- ============================================
-- FUNÇÃO: Verificar disponibilidade de estoque
-- ============================================
DELIMITER $$

CREATE FUNCTION verificar_estoque(produto_id_param INT, quantidade_param INT)
RETURNS BOOLEAN
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE estoque_atual INT;
    
    SELECT estoque INTO estoque_atual
    FROM produtos
    WHERE id = produto_id_param AND ativo = TRUE;
    
    IF estoque_atual IS NULL THEN
        RETURN FALSE;
    END IF;
    
    IF estoque_atual >= quantidade_param THEN
        RETURN TRUE;
    ELSE
        RETURN FALSE;
    END IF;
END$$

DELIMITER ;

-- ============================================
-- PROCEDURE: Inserção massiva de produtos
-- ============================================
DELIMITER $$

CREATE PROCEDURE inserir_produtos_massa(
    IN categoria_id_param INT,
    IN quantidade INT
)
BEGIN
    DECLARE i INT DEFAULT 1;
    DECLARE nome_produto VARCHAR(200);
    DECLARE preco_produto DECIMAL(10, 2);
    
    WHILE i <= quantidade DO
        SET nome_produto = CONCAT('Produto em Massa ', i);
        SET preco_produto = ROUND(RAND() * 500 + 10, 2);
        
        INSERT INTO produtos (nome, descricao, preco, estoque, categoria_id, ativo)
        VALUES (
            nome_produto,
            CONCAT('Descrição do ', nome_produto),
            preco_produto,
            FLOOR(RAND() * 100) + 1,
            categoria_id_param,
            TRUE
        );
        
        SET i = i + 1;
    END WHILE;
END$$

DELIMITER ;

-- ============================================
-- DADOS INICIAIS
-- ============================================

-- Inserir categorias
INSERT INTO categorias (nome, descricao) VALUES
('Eletrônicos', 'Produtos eletrônicos e tecnologia'),
('Roupas', 'Vestuário e acessórios'),
('Livros', 'Livros e materiais educativos'),
('Casa e Decoração', 'Itens para casa e decoração'),
('Esportes', 'Artigos esportivos e fitness');

-- Inserir usuário administrador (senha: admin123)
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Administrador', 'admin@ecommerce.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Inserir usuário cliente de teste (senha: cliente123)
INSERT INTO usuarios (nome, email, senha, tipo, telefone, endereco) VALUES
('Cliente Teste', 'cliente@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente', '(41) 99999-9999', 'Rua Teste, 123');

-- Inserir produtos de exemplo
INSERT INTO produtos (nome, descricao, preco, estoque, categoria_id, imagem) VALUES
('Notebook Dell i5', 'Notebook Dell com processador Intel Core i5, 8GB RAM, 256GB SSD', 2999.90, 15, 1, 'notebook-dell.jpg'),
('Smartphone Samsung Galaxy', 'Smartphone Samsung Galaxy A54 128GB', 1599.90, 30, 1, 'samsung-galaxy.jpg'),
('Camiseta Básica', 'Camiseta 100% algodão, diversos tamanhos', 49.90, 100, 2, 'camiseta.jpg'),
('Calça Jeans', 'Calça jeans masculina slim fit', 129.90, 50, 2, 'calca-jeans.jpg'),
('Clean Code', 'Livro Clean Code - Robert C. Martin', 89.90, 25, 3, 'clean-code.jpg'),
('JavaScript Completo', 'Livro de JavaScript para iniciantes', 79.90, 20, 3, 'javascript-livro.jpg'),
('Luminária LED', 'Luminária de mesa LED com ajuste de intensidade', 159.90, 40, 4, 'luminaria-led.jpg'),
('Tapete Decorativo', 'Tapete decorativo 2x3m', 299.90, 15, 4, 'tapete.jpg'),
('Bola de Futebol', 'Bola oficial tamanho regulation', 89.90, 60, 5, 'bola-futebol.jpg'),
('Halteres 5kg', 'Par de halteres 5kg cada', 119.90, 35, 5, 'halteres.jpg');

-- Criar índices adicionais para otimização
CREATE INDEX idx_produtos_estoque ON produtos(estoque) WHERE estoque > 0;
CREATE INDEX idx_pedidos_data_status ON pedidos(created_at, status);

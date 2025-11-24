<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

$pageTitle = 'Produtos - ' . SITE_NAME;
$productModel = new Product();
$categoryModel = new Category();

// Obter filtros
$filters = [
    'ativo' => 1,
    'categoria_id' => get('categoria'),
    'search' => get('busca'),
    'min_preco' => get('min_preco'),
    'max_preco' => get('max_preco')
];

// Remover filtros vazios
$filters = array_filter($filters, function($value) {
    return $value !== null && $value !== '';
});

// Buscar produtos
$products = $productModel->getAll($filters);

// Buscar categorias
$categories = $categoryModel->getAll(1);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-shopping-bag"></i> Produtos</h1>
        <p>Encontre os melhores produtos para você</p>
    </div>
</div>

<section class="products-page">
    <div class="container">
        <div class="products-layout">
            <!-- Sidebar com Filtros -->
            <aside class="filters-sidebar">
                <div class="filter-box">
                    <h3><i class="fas fa-filter"></i> Filtros</h3>
                    
                    <form method="GET" action="">
                        <!-- Busca por nome -->
                        <div class="filter-group">
                            <label>Buscar Produto</label>
                            <input type="text" name="busca" class="form-control" 
                                   placeholder="Nome do produto..." 
                                   value="<?php echo get('busca'); ?>">
                        </div>
                        
                        <!-- Categorias -->
                        <div class="filter-group">
                            <label>Categoria</label>
                            <select name="categoria" class="form-control">
                                <option value="">Todas as Categorias</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo get('categoria') == $category['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['nome']); ?>
                                        (<?php echo $category['total_produtos']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Faixa de Preço -->
                        <div class="filter-group">
                            <label>Faixa de Preço</label>
                            <div class="price-inputs">
                                <input type="number" name="min_preco" class="form-control" 
                                       placeholder="Min" step="0.01" 
                                       value="<?php echo get('min_preco'); ?>">
                                <span>até</span>
                                <input type="number" name="max_preco" class="form-control" 
                                       placeholder="Max" step="0.01" 
                                       value="<?php echo get('max_preco'); ?>">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i> Filtrar
                        </button>
                        
                        <a href="<?php echo url('public/products.php'); ?>" class="btn btn-outline btn-block">
                            <i class="fas fa-times"></i> Limpar Filtros
                        </a>
                    </form>
                </div>
                
                <!-- Categorias Rápidas -->
                <div class="filter-box">
                    <h3><i class="fas fa-tags"></i> Categorias</h3>
                    <ul class="category-list">
                        <li>
                            <a href="<?php echo url('public/products.php'); ?>" 
                               class="<?php echo !get('categoria') ? 'active' : ''; ?>">
                                Todas as Categorias
                            </a>
                        </li>
                        <?php foreach ($categories as $category): ?>
                            <li>
                                <a href="<?php echo url('public/products.php?categoria=' . $category['id']); ?>"
                                   class="<?php echo get('categoria') == $category['id'] ? 'active' : ''; ?>">
                                    <?php echo htmlspecialchars($category['nome']); ?>
                                    <span class="count">(<?php echo $category['total_produtos']; ?>)</span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
            
            <!-- Lista de Produtos -->
            <div class="products-content">
                <div class="products-header">
                    <h2>
                        <?php if (count($products) > 0): ?>
                            <?php echo count($products); ?> produto(s) encontrado(s)
                        <?php else: ?>
                            Nenhum produto encontrado
                        <?php endif; ?>
                    </h2>
                </div>
                
                <?php if (count($products) > 0): ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <?php if ($product['imagem']): ?>
                                        <img src="<?php echo upload($product['imagem']); ?>" 
                                             alt="<?php echo htmlspecialchars($product['nome']); ?>">
                                    <?php else: ?>
                                        <img src="<?php echo asset('images/no-image.png'); ?>" alt="Sem imagem">
                                    <?php endif; ?>
                                    
                                    <?php if ($product['estoque'] <= 0): ?>
                                        <span class="badge badge-danger">Esgotado</span>
                                    <?php elseif ($product['estoque'] <= 10): ?>
                                        <span class="badge badge-warning">Últimas unidades</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="product-info">
                                    <h3 class="product-title">
                                        <a href="<?php echo url('public/product-detail.php?id=' . $product['id']); ?>">
                                            <?php echo htmlspecialchars($product['nome']); ?>
                                        </a>
                                    </h3>
                                    
                                    <?php if ($product['categoria_nome']): ?>
                                        <p class="product-category">
                                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['categoria_nome']); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <p class="product-description">
                                        <?php echo truncate($product['descricao'] ?? 'Sem descrição', 80); ?>
                                    </p>
                                    
                                    <p class="product-price"><?php echo formatPrice($product['preco']); ?></p>
                                    
                                    <div class="product-actions">
                                        <a href="<?php echo url('public/product-detail.php?id=' . $product['id']); ?>" 
                                           class="btn btn-secondary btn-sm">
                                            Ver Detalhes
                                        </a>
                                        
                                        <?php if ($product['estoque'] > 0): ?>
                                            <form method="POST" action="<?php echo url('public/cart.php'); ?>" style="display: inline;">
                                                <input type="hidden" name="action" value="add">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-cart-plus"></i> Adicionar
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-disabled btn-sm" disabled>
                                                Esgotado
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <h3>Nenhum produto encontrado</h3>
                        <p>Tente ajustar seus filtros de busca</p>
                        <a href="<?php echo url('public/products.php'); ?>" class="btn btn-primary">
                            Ver Todos os Produtos
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

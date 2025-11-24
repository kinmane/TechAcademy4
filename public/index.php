<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

$pageTitle = SITE_NAME . ' - Início';
$productModel = new Product();
$categoryModel = new Category();

// Buscar produtos em destaque
$featuredProducts = $productModel->getFeatured(8);

// Buscar categorias ativas
$categories = $categoryModel->getAll(1);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Bem-vindo à <?php echo SITE_NAME; ?></h1>
            <p>Os melhores produtos com os melhores preços</p>
            <a href="<?php echo url('public/products.php'); ?>" class="btn btn-primary">
                Ver Produtos <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Categorias -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Categorias</h2>
        <div class="categories-grid">
            <?php foreach ($categories as $category): ?>
                <a href="<?php echo url('public/products.php?categoria=' . $category['id']); ?>" class="category-card">
                    <i class="fas fa-tag"></i>
                    <h3><?php echo htmlspecialchars($category['nome']); ?></h3>
                    <span class="product-count"><?php echo $category['total_produtos']; ?> produtos</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produtos em Destaque -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Produtos em Destaque</h2>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if ($product['imagem']): ?>
                            <img src="<?php echo upload($product['imagem']); ?>" alt="<?php echo htmlspecialchars($product['nome']); ?>">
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
                        
                        <p class="product-price"><?php echo formatPrice($product['preco']); ?></p>
                        
                        <div class="product-actions">
                            <a href="<?php echo url('public/product-detail.php?id=' . $product['id']); ?>" class="btn btn-secondary btn-sm">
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
        
        <div class="text-center" style="margin-top: 2rem;">
            <a href="<?php echo url('public/products.php'); ?>" class="btn btn-outline">
                Ver Todos os Produtos <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Features -->
<section class="features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-shipping-fast"></i>
                <h3>Entrega Rápida</h3>
                <p>Entregamos em todo o Brasil</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Compra Segura</h3>
                <p>Seus dados protegidos</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-undo"></i>
                <h3>Troca Grátis</h3>
                <p>7 dias para trocas</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-headset"></i>
                <h3>Suporte 24/7</h3>
                <p>Atendimento sempre disponível</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

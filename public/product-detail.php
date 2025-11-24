<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

$pageTitle = 'Detalhes do Produto - ' . SITE_NAME;
$productModel = new Product();

$productId = get('id');

if (!$productId) {
    setError('Produto não encontrado!');
    redirect(url('public/products.php'));
}

$product = $productModel->findById($productId);

if (!$product || !$product['ativo']) {
    setError('Produto não encontrado ou indisponível!');
    redirect(url('public/products.php'));
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="product-detail-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?php echo url('public/index.php'); ?>">Início</a>
            <span>/</span>
            <a href="<?php echo url('public/products.php'); ?>">Produtos</a>
            <span>/</span>
            <span><?php echo htmlspecialchars($product['nome']); ?></span>
        </div>
        
        <div class="product-detail-layout">
            <div class="product-images">
                <div class="main-image">
                    <?php if ($product['imagem']): ?>
                        <img src="<?php echo upload($product['imagem']); ?>" 
                             alt="<?php echo htmlspecialchars($product['nome']); ?>">
                    <?php else: ?>
                        <img src="<?php echo asset('images/no-image.png'); ?>" alt="Sem imagem">
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="product-info-detail">
                <h1><?php echo htmlspecialchars($product['nome']); ?></h1>
                
                <?php if ($product['categoria_nome']): ?>
                    <p class="product-category">
                        <i class="fas fa-tag"></i>
                        <a href="<?php echo url('public/products.php?categoria=' . $product['categoria_id']); ?>">
                            <?php echo htmlspecialchars($product['categoria_nome']); ?>
                        </a>
                    </p>
                <?php endif; ?>
                
                <div class="price-section">
                    <p class="product-price"><?php echo formatPrice($product['preco']); ?></p>
                </div>
                
                <div class="stock-info">
                    <?php if ($product['estoque'] > 0): ?>
                        <span class="in-stock">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $product['estoque']; ?> unidades em estoque
                        </span>
                    <?php else: ?>
                        <span class="out-of-stock">
                            <i class="fas fa-times-circle"></i>
                            Produto esgotado
                        </span>
                    <?php endif; ?>
                </div>
                
                <?php if ($product['estoque'] > 0): ?>
                    <form method="POST" action="<?php echo url('public/cart.php'); ?>" class="add-to-cart-form">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        
                        <div class="quantity-selector">
                            <label for="quantity">Quantidade:</label>
                            <div class="quantity-input">
                                <button type="button" onclick="decrementQty()">-</button>
                                <input type="number" id="quantity" name="quantity" value="1" 
                                       min="1" max="<?php echo $product['estoque']; ?>">
                                <button type="button" onclick="incrementQty(<?php echo $product['estoque']; ?>)">+</button>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-large">
                            <i class="fas fa-cart-plus"></i> Adicionar ao Carrinho
                        </button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-disabled btn-large" disabled>
                        Produto Esgotado
                    </button>
                <?php endif; ?>
                
                <div class="product-features">
                    <h3>Detalhes do Produto</h3>
                    <?php if ($product['descricao']): ?>
                        <p><?php echo nl2br(htmlspecialchars($product['descricao'])); ?></p>
                    <?php else: ?>
                        <p>Sem descrição disponível.</p>
                    <?php endif; ?>
                </div>
                
                <div class="shipping-info">
                    <h3><i class="fas fa-truck"></i> Informações de Entrega</h3>
                    <ul>
                        <li><i class="fas fa-check"></i> Frete grátis para compras acima de R$ 200,00</li>
                        <li><i class="fas fa-check"></i> Entrega em até 7 dias úteis</li>
                        <li><i class="fas fa-check"></i> Troca grátis em até 7 dias</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.product-detail-page {
    padding: 2rem 0;
}

.breadcrumb {
    margin-bottom: 2rem;
    color: #777;
}

.breadcrumb a {
    color: var(--primary);
    text-decoration: none;
}

.breadcrumb span {
    margin: 0 0.5rem;
}

.product-detail-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.main-image img {
    width: 100%;
    border-radius: 10px;
    object-fit: cover;
}

.product-info-detail h1 {
    font-size: 2rem;
    margin-bottom: 1rem;
}

.price-section {
    margin: 2rem 0;
    padding: 1rem 0;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
}

.stock-info {
    margin-bottom: 2rem;
}

.in-stock {
    color: var(--success);
    font-weight: bold;
}

.out-of-stock {
    color: var(--danger);
    font-weight: bold;
}

.quantity-selector {
    margin-bottom: 1.5rem;
}

.quantity-input {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.quantity-input button {
    width: 40px;
    height: 40px;
    border: 1px solid #ddd;
    background-color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 1.2rem;
}

.quantity-input input {
    width: 80px;
    height: 40px;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.1rem;
    width: 100%;
    margin-bottom: 2rem;
}

.product-features,
.shipping-info {
    margin-top: 2rem;
}

.product-features h3,
.shipping-info h3 {
    margin-bottom: 1rem;
}

.shipping-info ul {
    list-style: none;
}

.shipping-info ul li {
    padding: 0.5rem 0;
}

.shipping-info ul li i {
    color: var(--success);
    margin-right: 0.5rem;
}

@media (max-width: 768px) {
    .product-detail-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function incrementQty(max) {
    const input = document.getElementById('quantity');
    const value = parseInt(input.value);
    if (value < max) {
        input.value = value + 1;
    }
}

function decrementQty() {
    const input = document.getElementById('quantity');
    const value = parseInt(input.value);
    if (value > 1) {
        input.value = value - 1;
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

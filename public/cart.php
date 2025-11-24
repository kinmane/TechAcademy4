<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

$pageTitle = 'Carrinho de Compras - ' . SITE_NAME;
$productModel = new Product();

// Inicializar carrinho na sessão
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Processar ações do carrinho
if (isPost()) {
    $action = post('action');
    $productId = (int)post('product_id');
    $quantity = (int)post('quantity', 1);
    
    switch ($action) {
        case 'add':
            // Verificar se o produto existe e tem estoque
            $product = $productModel->findById($productId);
            
            if ($product && $product['ativo'] && $product['estoque'] > 0) {
                // Se já existe no carrinho, aumentar quantidade
                if (isset($_SESSION['cart'][$productId])) {
                    $newQuantity = $_SESSION['cart'][$productId] + $quantity;
                    
                    // Verificar estoque
                    if ($newQuantity <= $product['estoque']) {
                        $_SESSION['cart'][$productId] = $newQuantity;
                        setSuccess('Produto adicionado ao carrinho!');
                    } else {
                        setError('Estoque insuficiente!');
                    }
                } else {
                    if ($quantity <= $product['estoque']) {
                        $_SESSION['cart'][$productId] = $quantity;
                        setSuccess('Produto adicionado ao carrinho!');
                    } else {
                        setError('Estoque insuficiente!');
                    }
                }
            } else {
                setError('Produto indisponível!');
            }
            break;
            
        case 'update':
            if (isset($_SESSION['cart'][$productId])) {
                if ($quantity > 0) {
                    $product = $productModel->findById($productId);
                    if ($quantity <= $product['estoque']) {
                        $_SESSION['cart'][$productId] = $quantity;
                        setSuccess('Carrinho atualizado!');
                    } else {
                        setError('Estoque insuficiente!');
                    }
                } else {
                    unset($_SESSION['cart'][$productId]);
                    setSuccess('Produto removido do carrinho!');
                }
            }
            break;
            
        case 'remove':
            if (isset($_SESSION['cart'][$productId])) {
                unset($_SESSION['cart'][$productId]);
                setSuccess('Produto removido do carrinho!');
            }
            break;
            
        case 'clear':
            $_SESSION['cart'] = [];
            setSuccess('Carrinho limpo!');
            break;
    }
    
    redirect(url('public/cart.php'));
}

// Buscar detalhes dos produtos no carrinho
$cartItems = [];
$subtotal = 0;

foreach ($_SESSION['cart'] as $productId => $quantity) {
    $product = $productModel->findById($productId);
    
    if ($product && $product['ativo']) {
        $itemTotal = $product['preco'] * $quantity;
        $subtotal += $itemTotal;
        
        $cartItems[] = [
            'id' => $product['id'],
            'nome' => $product['nome'],
            'preco' => $product['preco'],
            'imagem' => $product['imagem'],
            'estoque' => $product['estoque'],
            'quantidade' => $quantity,
            'subtotal' => $itemTotal
        ];
    }
}

$frete = $subtotal > 200 ? 0 : 15.00;
$total = $subtotal + $frete;

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-shopping-cart"></i> Carrinho de Compras</h1>
    </div>
</div>

<section class="cart-page">
    <div class="container">
        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Seu carrinho está vazio</h2>
                <p>Adicione produtos ao carrinho para continuar</p>
                <a href="<?php echo url('public/products.php'); ?>" class="btn btn-primary">
                    <i class="fas fa-shopping-bag"></i> Ver Produtos
                </a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <h2>Itens no Carrinho (<?php echo count($cartItems); ?>)</h2>
                    
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item">
                            <div class="item-image">
                                <?php if ($item['imagem']): ?>
                                    <img src="<?php echo upload($item['imagem']); ?>" alt="<?php echo htmlspecialchars($item['nome']); ?>">
                                <?php else: ?>
                                    <img src="<?php echo asset('images/no-image.png'); ?>" alt="Sem imagem">
                                <?php endif; ?>
                            </div>
                            
                            <div class="item-details">
                                <h3><?php echo htmlspecialchars($item['nome']); ?></h3>
                                <p class="item-price"><?php echo formatPrice($item['preco']); ?> por unidade</p>
                                
                                <?php if ($item['estoque'] < $item['quantidade']): ?>
                                    <p class="text-danger">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Estoque insuficiente! Disponível: <?php echo $item['estoque']; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="item-quantity">
                                <form method="POST" action="" class="quantity-form">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    
                                    <button type="button" class="qty-btn" onclick="decrementQty(this)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    
                                    <input type="number" name="quantity" value="<?php echo $item['quantidade']; ?>" 
                                           min="0" max="<?php echo $item['estoque']; ?>" class="qty-input">
                                    
                                    <button type="button" class="qty-btn" onclick="incrementQty(this, <?php echo $item['estoque']; ?>)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                    
                                    <button type="submit" class="btn-update" title="Atualizar">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>
                            </div>
                            
                            <div class="item-subtotal">
                                <p class="subtotal-label">Subtotal:</p>
                                <p class="subtotal-value"><?php echo formatPrice($item['subtotal']); ?></p>
                            </div>
                            
                            <div class="item-remove">
                                <form method="POST" action="">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="btn-remove" title="Remover">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="cart-actions">
                        <a href="<?php echo url('public/products.php'); ?>" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> Continuar Comprando
                        </a>
                        
                        <form method="POST" action="" style="display: inline;">
                            <input type="hidden" name="action" value="clear">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Deseja limpar o carrinho?')">
                                <i class="fas fa-trash"></i> Limpar Carrinho
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="cart-summary">
                    <h2>Resumo do Pedido</h2>
                    
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span><?php echo formatPrice($subtotal); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Frete:</span>
                        <span><?php echo $frete > 0 ? formatPrice($frete) : 'Grátis'; ?></span>
                    </div>
                    
                    <?php if ($frete > 0 && $subtotal < 200): ?>
                        <p class="free-shipping-info">
                            <i class="fas fa-truck"></i>
                            Falta <?php echo formatPrice(200 - $subtotal); ?> para frete grátis!
                        </p>
                    <?php endif; ?>
                    
                    <div class="summary-total">
                        <span>Total:</span>
                        <span class="total-value"><?php echo formatPrice($total); ?></span>
                    </div>
                    
                    <?php if (Auth::check()): ?>
                        <a href="<?php echo url('public/checkout.php'); ?>" class="btn btn-primary btn-block">
                            <i class="fas fa-check"></i> Finalizar Pedido
                        </a>
                    <?php else: ?>
                        <a href="<?php echo url('public/login.php'); ?>" class="btn btn-primary btn-block">
                            <i class="fas fa-sign-in-alt"></i> Faça Login para Continuar
                        </a>
                        <p class="text-center" style="margin-top: 1rem;">
                            Não tem conta? <a href="<?php echo url('public/register.php'); ?>">Cadastre-se</a>
                        </p>
                    <?php endif; ?>
                    
                    <div class="payment-methods">
                        <h4>Formas de Pagamento:</h4>
                        <div class="payment-icons">
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                            <i class="fab fa-cc-amex"></i>
                            <i class="fas fa-barcode"></i>
                            <i class="fab fa-pix"></i>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
function incrementQty(btn, max) {
    const input = btn.parentElement.querySelector('.qty-input');
    const currentValue = parseInt(input.value);
    if (currentValue < max) {
        input.value = currentValue + 1;
    }
}

function decrementQty(btn) {
    const input = btn.parentElement.querySelector('.qty-input');
    const currentValue = parseInt(input.value);
    if (currentValue > 1) {
        input.value = currentValue - 1;
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

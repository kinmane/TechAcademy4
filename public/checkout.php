<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::requireLogin();

$pageTitle = 'Finalizar Pedido - ' . SITE_NAME;
$productModel = new Product();
$orderModel = new Order();

// Verificar se há itens no carrinho
if (empty($_SESSION['cart'])) {
    setError('Seu carrinho está vazio!');
    redirect(url('public/cart.php'));
}

// Buscar detalhes dos produtos
$cartItems = [];
$subtotal = 0;

foreach ($_SESSION['cart'] as $productId => $quantity) {
    $product = $productModel->findById($productId);
    
    if ($product && $product['ativo']) {
        // Verificar estoque
        if ($quantity > $product['estoque']) {
            setError("Estoque insuficiente para o produto: {$product['nome']}");
            redirect(url('public/cart.php'));
        }
        
        $itemTotal = $product['preco'] * $quantity;
        $subtotal += $itemTotal;
        
        $cartItems[] = [
            'id' => $product['id'],
            'nome' => $product['nome'],
            'preco' => $product['preco'],
            'quantidade' => $quantity,
            'subtotal' => $itemTotal
        ];
    }
}

$frete = $subtotal > 200 ? 0 : 15.00;
$total = $subtotal + $frete;

// Processar finalização do pedido
if (isPost()) {
    $endereco = sanitize(post('endereco'));
    
    if (empty($endereco)) {
        setError('Por favor, informe o endereço de entrega!');
    } else {
        // Preparar itens para o pedido
        $orderItems = [];
        foreach ($cartItems as $item) {
            $orderItems[] = [
                'produto_id' => $item['id'],
                'quantidade' => $item['quantidade'],
                'preco_unitario' => $item['preco']
            ];
        }
        
        // Criar pedido
        $orderId = $orderModel->create(Auth::id(), $total, $endereco, $orderItems);
        
        if ($orderId) {
            // Limpar carrinho
            $_SESSION['cart'] = [];
            
            setSuccess('Pedido realizado com sucesso! Número do pedido: #' . $orderId);
            redirect(url('public/orders.php'));
        } else {
            setError('Erro ao processar pedido. Tente novamente.');
        }
    }
}

// Buscar dados do usuário
$userModel = new User();
$user = $userModel->findById(Auth::id());

require_once __DIR__ . '/../includes/header.php';
?>

<div class="checkout-page">
    <div class="container">
        <h1><i class="fas fa-shopping-cart"></i> Finalizar Pedido</h1>
        
        <div class="checkout-layout">
            <div class="checkout-form">
                <h2>Dados de Entrega</h2>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nome">Nome Completo</label>
                        <input type="text" id="nome" class="form-control" 
                               value="<?php echo htmlspecialchars($user['nome']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" class="form-control" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input type="tel" id="telefone" class="form-control" 
                               value="<?php echo htmlspecialchars($user['telefone'] ?? ''); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="endereco">Endereço de Entrega *</label>
                        <textarea id="endereco" name="endereco" class="form-control" 
                                  rows="4" required><?php echo htmlspecialchars($user['endereco'] ?? ''); ?></textarea>
                        <small>Informe: Rua, número, bairro, cidade, estado e CEP</small>
                    </div>
                    
                    <div class="payment-methods">
                        <h3>Forma de Pagamento</h3>
                        <div class="payment-option">
                            <input type="radio" id="pix" name="payment" value="pix" checked>
                            <label for="pix">
                                <i class="fab fa-pix"></i> PIX
                            </label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" id="boleto" name="payment" value="boleto">
                            <label for="boleto">
                                <i class="fas fa-barcode"></i> Boleto Bancário
                            </label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" id="credito" name="payment" value="credito">
                            <label for="credito">
                                <i class="fas fa-credit-card"></i> Cartão de Crédito
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block btn-large">
                        <i class="fas fa-check"></i> Confirmar Pedido
                    </button>
                </form>
            </div>
            
            <div class="order-summary">
                <h2>Resumo do Pedido</h2>
                
                <div class="summary-items">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="summary-item">
                            <div class="item-info">
                                <span class="item-name"><?php echo htmlspecialchars($item['nome']); ?></span>
                                <span class="item-qty">x<?php echo $item['quantidade']; ?></span>
                            </div>
                            <span class="item-price"><?php echo formatPrice($item['subtotal']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-totals">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span><?php echo formatPrice($subtotal); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Frete:</span>
                        <span><?php echo $frete > 0 ? formatPrice($frete) : 'Grátis'; ?></span>
                    </div>
                    
                    <div class="summary-total">
                        <span>Total:</span>
                        <span><?php echo formatPrice($total); ?></span>
                    </div>
                </div>
                
                <div class="security-badges">
                    <p><i class="fas fa-lock"></i> Compra 100% segura</p>
                    <p><i class="fas fa-shield-alt"></i> Seus dados protegidos</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-page {
    padding: 2rem 0;
    min-height: 70vh;
}

.checkout-page h1 {
    text-align: center;
    margin-bottom: 2rem;
}

.checkout-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}

.checkout-form,
.order-summary {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.checkout-form h2,
.order-summary h2 {
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--light);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: bold;
}

.form-group small {
    display: block;
    color: #777;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.payment-methods {
    margin: 2rem 0;
}

.payment-methods h3 {
    margin-bottom: 1rem;
}

.payment-option {
    margin-bottom: 1rem;
    padding: 1rem;
    border: 2px solid #ddd;
    border-radius: 5px;
    cursor: pointer;
    transition: border-color 0.3s;
}

.payment-option:has(input:checked) {
    border-color: var(--primary);
    background-color: rgba(52, 152, 219, 0.05);
}

.payment-option label {
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-left: 0.5rem;
}

.payment-option i {
    font-size: 1.5rem;
}

.summary-items {
    margin-bottom: 1.5rem;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid #eee;
}

.item-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.item-qty {
    color: #777;
    font-size: 0.875rem;
}

.summary-totals {
    border-top: 2px solid var(--light);
    padding-top: 1rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    padding: 1rem 0;
    border-top: 2px solid var(--light);
    margin-top: 1rem;
    font-size: 1.25rem;
    font-weight: bold;
}

.security-badges {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid #eee;
    text-align: center;
    color: var(--success);
}

.security-badges p {
    margin-bottom: 0.5rem;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

@media (max-width: 968px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

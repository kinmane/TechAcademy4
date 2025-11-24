<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::requireLogin();

$pageTitle = 'Meus Pedidos - ' . SITE_NAME;
$orderModel = new Order();

// Buscar pedidos do usuário
$orders = $orderModel->getAll(['usuario_id' => Auth::id()]);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="orders-page">
    <div class="container">
        <h1><i class="fas fa-shopping-bag"></i> Meus Pedidos</h1>
        
        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-bag"></i>
                <h2>Você ainda não fez nenhum pedido</h2>
                <p>Comece a comprar agora!</p>
                <a href="<?php echo url('public/products.php'); ?>" class="btn btn-primary">
                    <i class="fas fa-shopping-cart"></i> Ver Produtos
                </a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <?php $items = $orderModel->getItems($order['id']); ?>
                    
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-info">
                                <h3>Pedido #<?php echo $order['id']; ?></h3>
                                <p class="order-date">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo formatDate($order['created_at'], 'd/m/Y H:i'); ?>
                                </p>
                            </div>
                            
                            <div class="order-status">
                                <span class="badge badge-<?php echo $order['status']; ?>">
                                    <?php 
                                    $statusLabels = [
                                        'pendente' => 'Pendente',
                                        'processando' => 'Processando',
                                        'enviado' => 'Enviado',
                                        'entregue' => 'Entregue',
                                        'cancelado' => 'Cancelado'
                                    ];
                                    echo $statusLabels[$order['status']] ?? ucfirst($order['status']);
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="order-items">
                            <?php foreach ($items as $item): ?>
                                <div class="order-item">
                                    <div class="item-image">
                                        <?php if ($item['produto_imagem']): ?>
                                            <img src="<?php echo upload($item['produto_imagem']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['produto_nome']); ?>">
                                        <?php else: ?>
                                            <img src="<?php echo asset('images/no-image.png'); ?>" alt="Sem imagem">
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="item-details">
                                        <h4><?php echo htmlspecialchars($item['produto_nome']); ?></h4>
                                        <p>Quantidade: <?php echo $item['quantidade']; ?>x</p>
                                        <p>Preço unitário: <?php echo formatPrice($item['preco_unitario']); ?></p>
                                    </div>
                                    
                                    <div class="item-total">
                                        <?php echo formatPrice($item['subtotal']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="order-footer">
                            <div class="order-address">
                                <h4><i class="fas fa-map-marker-alt"></i> Endereço de Entrega</h4>
                                <p><?php echo nl2br(htmlspecialchars($order['endereco_entrega'])); ?></p>
                            </div>
                            
                            <div class="order-total">
                                <h4>Total do Pedido</h4>
                                <p class="total-value"><?php echo formatPrice($order['total']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.orders-page {
    padding: 2rem 0;
    min-height: 70vh;
}

.orders-page h1 {
    text-align: center;
    margin-bottom: 2rem;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.empty-state i {
    font-size: 5rem;
    color: var(--gray);
    margin-bottom: 1rem;
}

.empty-state h2 {
    margin-bottom: 1rem;
}

.empty-state p {
    color: #777;
    margin-bottom: 2rem;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.order-card {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    overflow: hidden;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    background-color: var(--light);
    border-bottom: 1px solid #ddd;
}

.order-info h3 {
    margin-bottom: 0.5rem;
}

.order-date {
    color: #777;
    font-size: 0.875rem;
}

.order-items {
    padding: 1.5rem;
}

.order-item {
    display: flex;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid #eee;
}

.order-item:last-child {
    border-bottom: none;
}

.item-image {
    width: 80px;
    height: 80px;
    flex-shrink: 0;
}

.item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 5px;
}

.item-details {
    flex: 1;
}

.item-details h4 {
    margin-bottom: 0.5rem;
}

.item-details p {
    color: #777;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.item-total {
    font-size: 1.25rem;
    font-weight: bold;
    color: var(--success);
}

.order-footer {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    padding: 1.5rem;
    background-color: #f8f9fa;
    border-top: 1px solid #ddd;
}

.order-address h4,
.order-total h4 {
    margin-bottom: 0.5rem;
}

.order-address p {
    color: #777;
    line-height: 1.6;
}

.order-total {
    text-align: right;
}

.total-value {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--success);
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .order-footer {
        grid-template-columns: 1fr;
    }
    
    .order-total {
        text-align: left;
    }
    
    .order-item {
        flex-direction: column;
    }
    
    .item-image {
        width: 100%;
        height: 200px;
    }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

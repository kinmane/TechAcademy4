<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

// Requerer autenticação de administrador
Auth::requireAdmin();

$pageTitle = 'Painel Administrativo - ' . SITE_NAME;

$productModel = new Product();
$categoryModel = new Category();
$userModel = new User();
$orderModel = new Order();

// Obter estatísticas
$stats = [
    'total_produtos' => $productModel->count(1),
    'total_categorias' => $categoryModel->count(),
    'total_clientes' => $userModel->count('cliente'),
    'total_pedidos' => $orderModel->count(),
    'pedidos_pendentes' => $orderModel->count(['status' => 'pendente']),
    'vendas_total' => $orderModel->getTotalSales(),
    'vendas_mes' => $orderModel->getTotalSales(30),
    'produtos_baixo_estoque' => count($productModel->getLowStock(10))
];

// Pedidos recentes
$recentOrders = $orderModel->getRecent(5);

// Produtos com estoque baixo
$lowStockProducts = $productModel->getLowStock(10);

require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="dashboard">
    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
    <p class="subtitle">Bem-vindo, <?php echo Auth::user()['nome']; ?>!</p>
    
    <!-- Cards de Estatísticas -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-details">
                <h3><?php echo $stats['total_produtos']; ?></h3>
                <p>Produtos Ativos</p>
            </div>
        </div>
        
        <div class="stat-card green">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-details">
                <h3><?php echo $stats['total_pedidos']; ?></h3>
                <p>Total de Pedidos</p>
            </div>
        </div>
        
        <div class="stat-card orange">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-details">
                <h3><?php echo $stats['total_clientes']; ?></h3>
                <p>Clientes</p>
            </div>
        </div>
        
        <div class="stat-card purple">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-details">
                <h3><?php echo formatPrice($stats['vendas_total']); ?></h3>
                <p>Total em Vendas</p>
            </div>
        </div>
        
        <div class="stat-card red">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-details">
                <h3><?php echo $stats['pedidos_pendentes']; ?></h3>
                <p>Pedidos Pendentes</p>
            </div>
        </div>
        
        <div class="stat-card teal">
            <div class="stat-icon">
                <i class="fas fa-calendar-month"></i>
            </div>
            <div class="stat-details">
                <h3><?php echo formatPrice($stats['vendas_mes']); ?></h3>
                <p>Vendas do Mês</p>
            </div>
        </div>
        
        <div class="stat-card yellow">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-details">
                <h3><?php echo $stats['total_categorias']; ?></h3>
                <p>Categorias</p>
            </div>
        </div>
        
        <div class="stat-card pink">
            <div class="stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-details">
                <h3><?php echo $stats['produtos_baixo_estoque']; ?></h3>
                <p>Estoque Baixo</p>
            </div>
        </div>
    </div>
    
    <div class="dashboard-row">
        <!-- Pedidos Recentes -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2><i class="fas fa-shopping-bag"></i> Pedidos Recentes</h2>
                <a href="<?php echo url('admin/orders.php'); ?>" class="btn btn-sm btn-outline">Ver Todos</a>
            </div>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentOrders)): ?>
                            <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['cliente_nome']); ?></td>
                                    <td><?php echo formatPrice($order['total']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($order['created_at'], 'd/m/Y'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Nenhum pedido encontrado</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Produtos com Estoque Baixo -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2><i class="fas fa-exclamation-triangle"></i> Estoque Baixo</h2>
                <a href="<?php echo url('admin/products.php'); ?>" class="btn btn-sm btn-outline">Ver Todos</a>
            </div>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Estoque</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($lowStockProducts)): ?>
                            <?php foreach ($lowStockProducts as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['nome']); ?></td>
                                    <td>
                                        <span class="badge badge-warning">
                                            <?php echo $product['estoque']; ?> unidades
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo url('admin/products.php?action=edit&id=' . $product['id']); ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">Todos os produtos têm estoque adequado</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>

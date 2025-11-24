<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::requireAdmin();

$pageTitle = 'Gerenciar Pedidos - ' . SITE_NAME;
$orderModel = new Order();

$action = get('action', 'list');
$orderId = get('id');

// Processar atualização de status
if (isPost() && post('action') == 'update_status') {
    $id = post('id');
    $status = post('status');
    
    if ($orderModel->updateStatus($id, $status)) {
        setSuccess('Status do pedido atualizado com sucesso!');
    } else {
        setError('Erro ao atualizar status do pedido.');
    }
    redirect(url('admin/orders.php'));
}

// Buscar pedidos
$orders = $orderModel->getAll();

require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-page">
    <div class="page-header">
        <h1><i class="fas fa-shopping-cart"></i> Pedidos</h1>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Data</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['cliente_nome']); ?></td>
                                <td><?php echo formatPrice($order['total']); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                                        <select name="status" class="form-control form-control-sm" 
                                                onchange="this.form.submit()" style="display: inline-block; width: auto;">
                                            <option value="pendente" <?php echo $order['status'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                                            <option value="processando" <?php echo $order['status'] == 'processando' ? 'selected' : ''; ?>>Processando</option>
                                            <option value="enviado" <?php echo $order['status'] == 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                                            <option value="entregue" <?php echo $order['status'] == 'entregue' ? 'selected' : ''; ?>>Entregue</option>
                                            <option value="cancelado" <?php echo $order['status'] == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                                        </select>
                                    </form>
                                </td>
                                <td><?php echo formatDate($order['created_at'], 'd/m/Y H:i'); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" 
                                            onclick="viewOrder(<?php echo $order['id']; ?>)">
                                        <i class="fas fa-eye"></i> Ver Detalhes
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal para detalhes do pedido -->
<div id="orderModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <div id="orderDetails"></div>
    </div>
</div>

<style>
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    max-width: 800px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
    position: relative;
}

.modal-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    font-size: 2rem;
    cursor: pointer;
    color: #777;
}

.modal-close:hover {
    color: #000;
}

.form-control-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}
</style>

<script>
function viewOrder(orderId) {
    // Buscar detalhes do pedido via AJAX (simplificado)
    document.getElementById('orderDetails').innerHTML = `
        <h2>Pedido #${orderId}</h2>
        <p>Carregando detalhes...</p>
    `;
    document.getElementById('orderModal').style.display = 'flex';
    
    // Aqui você poderia fazer uma chamada AJAX para buscar os detalhes
    // Por enquanto, apenas mostramos o ID
}

function closeModal() {
    document.getElementById('orderModal').style.display = 'none';
}

// Fechar modal ao clicar fora
window.onclick = function(event) {
    const modal = document.getElementById('orderModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>

<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::requireAdmin();

$pageTitle = 'Gerenciar Produtos - ' . SITE_NAME;
$productModel = new Product();
$categoryModel = new Category();

$action = get('action', 'list');
$productId = get('id');

// Processar ações
if (isPost()) {
    $postAction = post('action');
    
    if ($postAction == 'create' || $postAction == 'update') {
        $data = [
            'nome' => sanitize(post('nome')),
            'descricao' => sanitize(post('descricao')),
            'preco' => post('preco'),
            'estoque' => post('estoque'),
            'categoria_id' => post('categoria_id'),
            'ativo' => post('ativo', 1)
        ];
        
        // Validar
        $errors = $productModel->validate($data);
        
        if (empty($errors)) {
            // Upload de imagem
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
                $imagePath = uploadImage($_FILES['imagem'], 'products');
                if ($imagePath) {
                    $data['imagem'] = $imagePath;
                }
            }
            
            if ($postAction == 'create') {
                if ($productModel->create($data)) {
                    setSuccess('Produto criado com sucesso!');
                    redirect(url('admin/products.php'));
                }
            } else {
                $id = post('id');
                if ($productModel->update($id, $data)) {
                    setSuccess('Produto atualizado com sucesso!');
                    redirect(url('admin/products.php'));
                }
            }
        }
    } elseif ($postAction == 'delete') {
        $id = post('id');
        if ($productModel->delete($id)) {
            setSuccess('Produto removido com sucesso!');
        }
        redirect(url('admin/products.php'));
    }
}

// Buscar dados para edição
$product = null;
if ($action == 'edit' && $productId) {
    $product = $productModel->findById($productId);
    if (!$product) {
        setError('Produto não encontrado!');
        redirect(url('admin/products.php'));
    }
}

// Listar produtos
$products = $productModel->getAll();
$categories = $categoryModel->getAll();

require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-page">
    <?php if ($action == 'list'): ?>
        <!-- Listagem de Produtos -->
        <div class="page-header">
            <h1><i class="fas fa-box"></i> Produtos</h1>
            <a href="?action=create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Novo Produto
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Imagem</th>
                                <th>Nome</th>
                                <th>Categoria</th>
                                <th>Preço</th>
                                <th>Estoque</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $prod): ?>
                                <tr>
                                    <td><?php echo $prod['id']; ?></td>
                                    <td>
                                        <?php if ($prod['imagem']): ?>
                                            <img src="<?php echo upload($prod['imagem']); ?>" 
                                                 alt="<?php echo htmlspecialchars($prod['nome']); ?>"
                                                 class="table-image">
                                        <?php else: ?>
                                            <img src="<?php echo asset('images/no-image.png'); ?>" 
                                                 alt="Sem imagem" class="table-image">
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($prod['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($prod['categoria_nome'] ?? 'Sem categoria'); ?></td>
                                    <td><?php echo formatPrice($prod['preco']); ?></td>
                                    <td>
                                        <?php if ($prod['estoque'] <= 0): ?>
                                            <span class="badge badge-danger"><?php echo $prod['estoque']; ?></span>
                                        <?php elseif ($prod['estoque'] <= 10): ?>
                                            <span class="badge badge-warning"><?php echo $prod['estoque']; ?></span>
                                        <?php else: ?>
                                            <span class="badge badge-success"><?php echo $prod['estoque']; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($prod['ativo']): ?>
                                            <span class="badge badge-success">Ativo</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Inativo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a href="?action=edit&id=<?php echo $prod['id']; ?>" 
                                           class="btn btn-sm btn-primary" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form method="POST" style="display: inline;" 
                                              onsubmit="return confirm('Deseja realmente remover este produto?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $prod['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Remover">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    <?php else: ?>
        <!-- Formulário de Criar/Editar -->
        <div class="page-header">
            <h1>
                <i class="fas fa-<?php echo $action == 'create' ? 'plus' : 'edit'; ?>"></i>
                <?php echo $action == 'create' ? 'Novo Produto' : 'Editar Produto'; ?>
            </h1>
            <a href="?action=list" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <?php if (isset($errors) && !empty($errors)): ?>
                    <div class="alert alert-error">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $action == 'create' ? 'create' : 'update'; ?>">
                    <?php if ($action == 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group col-md-8">
                            <label for="nome">Nome do Produto *</label>
                            <input type="text" id="nome" name="nome" class="form-control" 
                                   value="<?php echo $product['nome'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="categoria_id">Categoria</label>
                            <select id="categoria_id" name="categoria_id" class="form-control">
                                <option value="">Sem categoria</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo ($product['categoria_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['nome']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao" class="form-control" rows="4"><?php echo $product['descricao'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="preco">Preço *</label>
                            <input type="number" id="preco" name="preco" class="form-control" 
                                   step="0.01" min="0" value="<?php echo $product['preco'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="estoque">Estoque *</label>
                            <input type="number" id="estoque" name="estoque" class="form-control" 
                                   min="0" value="<?php echo $product['estoque'] ?? 0; ?>" required>
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="ativo">Status</label>
                            <select id="ativo" name="ativo" class="form-control">
                                <option value="1" <?php echo ($product['ativo'] ?? 1) == 1 ? 'selected' : ''; ?>>Ativo</option>
                                <option value="0" <?php echo ($product['ativo'] ?? 1) == 0 ? 'selected' : ''; ?>>Inativo</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="imagem">Imagem do Produto</label>
                        <?php if ($action == 'edit' && $product['imagem']): ?>
                            <div class="current-image">
                                <img src="<?php echo upload($product['imagem']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['nome']); ?>"
                                     style="max-width: 200px; margin-bottom: 10px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" id="imagem" name="imagem" class="form-control" accept="image/*">
                        <small class="form-text">Formatos aceitos: JPG, PNG, GIF, WEBP. Tamanho máximo: 5MB</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Salvar
                        </button>
                        <a href="?action=list" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>

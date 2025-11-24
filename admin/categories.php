<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::requireAdmin();

$pageTitle = 'Gerenciar Categorias - ' . SITE_NAME;
$categoryModel = new Category();

$action = get('action', 'list');
$categoryId = get('id');

// Processar ações
if (isPost()) {
    $postAction = post('action');
    
    if ($postAction == 'create' || $postAction == 'update') {
        $data = [
            'nome' => sanitize(post('nome')),
            'descricao' => sanitize(post('descricao')),
            'ativa' => post('ativa', 1)
        ];
        
        $errors = $categoryModel->validate($data);
        
        if (empty($errors)) {
            if ($postAction == 'create') {
                if ($categoryModel->create($data)) {
                    setSuccess('Categoria criada com sucesso!');
                    redirect(url('admin/categories.php'));
                }
            } else {
                $id = post('id');
                if ($categoryModel->update($id, $data)) {
                    setSuccess('Categoria atualizada com sucesso!');
                    redirect(url('admin/categories.php'));
                }
            }
        }
    } elseif ($postAction == 'delete') {
        $id = post('id');
        if ($categoryModel->delete($id)) {
            setSuccess('Categoria removida com sucesso!');
        }
        redirect(url('admin/categories.php'));
    }
}

$category = null;
if ($action == 'edit' && $categoryId) {
    $category = $categoryModel->findById($categoryId);
    if (!$category) {
        setError('Categoria não encontrada!');
        redirect(url('admin/categories.php'));
    }
}

$categories = $categoryModel->getAll();

require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-page">
    <?php if ($action == 'list'): ?>
        <div class="page-header">
            <h1><i class="fas fa-tags"></i> Categorias</h1>
            <a href="?action=create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nova Categoria
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Produtos</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td><?php echo $cat['id']; ?></td>
                                    <td><?php echo htmlspecialchars($cat['nome']); ?></td>
                                    <td><?php echo truncate($cat['descricao'] ?? 'Sem descrição', 50); ?></td>
                                    <td><span class="badge badge-info"><?php echo $cat['total_produtos']; ?></span></td>
                                    <td>
                                        <?php if ($cat['ativa']): ?>
                                            <span class="badge badge-success">Ativa</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Inativa</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a href="?action=edit&id=<?php echo $cat['id']; ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form method="POST" style="display: inline;" 
                                              onsubmit="return confirm('Deseja realmente remover esta categoria?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">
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
        <div class="page-header">
            <h1>
                <i class="fas fa-<?php echo $action == 'create' ? 'plus' : 'edit'; ?>"></i>
                <?php echo $action == 'create' ? 'Nova Categoria' : 'Editar Categoria'; ?>
            </h1>
            <a href="?action=list" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $action == 'create' ? 'create' : 'update'; ?>">
                    <?php if ($action == 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="nome">Nome da Categoria *</label>
                        <input type="text" id="nome" name="nome" class="form-control" 
                               value="<?php echo $category['nome'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao" class="form-control" rows="4"><?php echo $category['descricao'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="ativa">Status</label>
                        <select id="ativa" name="ativa" class="form-control">
                            <option value="1" <?php echo ($category['ativa'] ?? 1) == 1 ? 'selected' : ''; ?>>Ativa</option>
                            <option value="0" <?php echo ($category['ativa'] ?? 1) == 0 ? 'selected' : ''; ?>>Inativa</option>
                        </select>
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

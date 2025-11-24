<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

// Se já estiver logado, redirecionar
if (Auth::check()) {
    redirect(url('public/index.php'));
}

$pageTitle = 'Cadastro - ' . SITE_NAME;
$errors = [];

if (isPost()) {
    $nome = sanitize(post('nome'));
    $email = sanitize(post('email'));
    $senha = post('senha');
    $confirmar_senha = post('confirmar_senha');
    $telefone = sanitize(post('telefone'));
    $endereco = sanitize(post('endereco'));
    
    $userModel = new User();
    
    // Validar dados
    $errors = $userModel->validate([
        'nome' => $nome,
        'email' => $email,
        'senha' => $senha
    ]);
    
    if ($senha !== $confirmar_senha) {
        $errors[] = 'As senhas não coincidem';
    }
    
    if (empty($errors)) {
        $userId = $userModel->create([
            'nome' => $nome,
            'email' => $email,
            'senha' => $senha,
            'tipo' => 'cliente',
            'telefone' => $telefone,
            'endereco' => $endereco
        ]);
        
        if ($userId) {
            setSuccess('Cadastro realizado com sucesso! Faça login para continuar.');
            redirect(url('public/login.php'));
        } else {
            $errors[] = 'Erro ao criar conta. Tente novamente.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-page">
    <div class="container">
        <div class="auth-box">
            <div class="auth-header">
                <h1><i class="fas fa-user-plus"></i> Cadastro</h1>
                <p>Crie sua conta</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form">
                <div class="form-group">
                    <label for="nome">
                        <i class="fas fa-user"></i> Nome Completo *
                    </label>
                    <input type="text" id="nome" name="nome" class="form-control" 
                           value="<?php echo $nome ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email *
                    </label>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="<?php echo $email ?? ''; ?>" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="senha">
                            <i class="fas fa-lock"></i> Senha *
                        </label>
                        <input type="password" id="senha" name="senha" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmar_senha">
                            <i class="fas fa-lock"></i> Confirmar Senha *
                        </label>
                        <input type="password" id="confirmar_senha" name="confirmar_senha" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="telefone">
                        <i class="fas fa-phone"></i> Telefone
                    </label>
                    <input type="tel" id="telefone" name="telefone" class="form-control" 
                           value="<?php echo $telefone ?? ''; ?>" placeholder="(00) 00000-0000">
                </div>
                
                <div class="form-group">
                    <label for="endereco">
                        <i class="fas fa-map-marker-alt"></i> Endereço
                    </label>
                    <textarea id="endereco" name="endereco" class="form-control" rows="3"><?php echo $endereco ?? ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus"></i> Cadastrar
                </button>
                
                <div class="auth-footer">
                    <p>Já tem uma conta? <a href="<?php echo url('public/login.php'); ?>">Faça login</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

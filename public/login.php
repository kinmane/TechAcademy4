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

$pageTitle = 'Login - ' . SITE_NAME;
$errors = [];

if (isPost()) {
    $email = sanitize(post('email'));
    $senha = post('senha');
    $lembrar = post('lembrar');
    
    if (empty($email)) {
        $errors[] = 'Email é obrigatório';
    }
    
    if (empty($senha)) {
        $errors[] = 'Senha é obrigatória';
    }
    
    if (empty($errors)) {
        if (Auth::login($email, $senha)) {
            setSuccess('Login realizado com sucesso!');
            
            // Redirecionar baseado no tipo de usuário
            if (Auth::isAdmin()) {
                redirect(url('admin/index.php'));
            } else {
                redirect(url('public/index.php'));
            }
        } else {
            $errors[] = 'Email ou senha incorretos';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-page">
    <div class="container">
        <div class="auth-box">
            <div class="auth-header">
                <h1><i class="fas fa-sign-in-alt"></i> Login</h1>
                <p>Entre com sua conta</p>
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
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="<?php echo $email ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="senha">
                        <i class="fas fa-lock"></i> Senha
                    </label>
                    <input type="password" id="senha" name="senha" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="lembrar" value="1">
                        Lembrar-me
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Entrar
                </button>
                
                <div class="auth-footer">
                    <p>Não tem uma conta? <a href="<?php echo url('public/register.php'); ?>">Cadastre-se</a></p>
                </div>
            </form>
            
            <!-- Login Teste -->
            <div class="test-accounts">
                <p><strong>Contas para Teste:</strong></p>
                <ul>
                    <li>Admin: admin@ecommerce.com / admin123</li>
                    <li>Cliente: cliente@email.com / cliente123</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

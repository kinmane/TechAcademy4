<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? SITE_NAME; ?></title>
    <meta name="description" content="<?php echo $pageDescription ?? 'E-commerce completo com painel administrativo'; ?>">
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/cart.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php if (isset($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="<?php echo url('public/index.php'); ?>">
                    <i class="fas fa-store"></i>
                    <?php echo SITE_NAME; ?>
                </a>
            </div>
            
            <div class="navbar-menu">
                <a href="<?php echo url('public/index.php'); ?>">Início</a>
                <a href="<?php echo url('public/products.php'); ?>">Produtos</a>
                <a href="<?php echo url('public/about.php'); ?>">Sobre</a>
                <a href="<?php echo url('public/contact.php'); ?>">Contato</a>
            </div>
            
            <div class="navbar-actions">
                <a href="<?php echo url('public/cart.php'); ?>" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="cart-badge"><?php echo count($_SESSION['cart']); ?></span>
                    <?php endif; ?>
                </a>
                
                <?php if (Auth::check()): ?>
                    <div class="user-menu">
                        <a href="#" class="user-icon">
                            <i class="fas fa-user"></i>
                            <?php echo Auth::user()['nome']; ?>
                        </a>
                        <div class="user-dropdown">
                            <?php if (Auth::isAdmin()): ?>
                                <a href="<?php echo url('admin/index.php'); ?>">
                                    <i class="fas fa-cog"></i> Painel Admin
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo url('public/orders.php'); ?>">
                                <i class="fas fa-shopping-bag"></i> Meus Pedidos
                            </a>
                            <a href="<?php echo url('public/profile.php'); ?>">
                                <i class="fas fa-user-edit"></i> Meu Perfil
                            </a>
                            <a href="<?php echo url('public/logout.php'); ?>">
                                <i class="fas fa-sign-out-alt"></i> Sair
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo url('public/login.php'); ?>" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Entrar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <!-- Mensagens de Feedback -->
    <?php if ($success = getSuccess()): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo $success; ?>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endif; ?>
    
    <?php if ($error = getError()): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $error; ?>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endif; ?>
    
    <!-- Conteúdo Principal -->
    <main class="main-content">

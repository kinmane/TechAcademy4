<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

$pageTitle = 'Sobre Nós - ' . SITE_NAME;

require_once __DIR__ . '/../includes/header.php';
?>

<div class="about-page">
    <div class="container">
        <h1><i class="fas fa-info-circle"></i> Sobre a TechStore</h1>
        
        <div class="about-content">
            <section class="about-section">
                <h2>Quem Somos</h2>
                <p>
                    A TechStore é uma plataforma de e-commerce moderna e completa, desenvolvida com as 
                    melhores práticas de desenvolvimento web. Nosso objetivo é proporcionar uma experiência 
                    de compra excepcional, unindo tecnologia de ponta com um design intuitivo e responsivo.
                </p>
            </section>
            
            <section class="about-section">
                <h2>Nossa Missão</h2>
                <p>
                    Democratizar o acesso a produtos de qualidade através de uma plataforma segura, 
                    eficiente e fácil de usar. Oferecemos uma ampla variedade de produtos com os 
                    melhores preços do mercado.
                </p>
            </section>
            
            <section class="about-section">
                <h2>Tecnologia</h2>
                <p>
                    Este projeto foi desenvolvido utilizando:
                </p>
                <ul>
                    <li><strong>PHP 7.4+</strong> - Programação Orientada a Objetos</li>
                    <li><strong>MySQL</strong> - Banco de dados relacional</li>
                    <li><strong>Arquitetura MVC</strong> - Models, Views e Controllers</li>
                    <li><strong>PDO</strong> - Prepared Statements para segurança</li>
                    <li><strong>HTML5, CSS3, JavaScript</strong> - Front-end moderno</li>
                    <li><strong>Design Responsivo</strong> - Compatível com todos os dispositivos</li>
                </ul>
            </section>
            
            <section class="about-section">
                <h2>Funcionalidades</h2>
                <div class="features-list">
                    <div class="feature-item">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Carrinho de Compras</h3>
                        <p>Sistema completo com controle de estoque</p>
                    </div>
                    
                    <div class="feature-item">
                        <i class="fas fa-lock"></i>
                        <h3>Segurança</h3>
                        <p>Criptografia de senhas e proteção de dados</p>
                    </div>
                    
                    <div class="feature-item">
                        <i class="fas fa-cog"></i>
                        <h3>Painel Admin</h3>
                        <p>Gerenciamento completo de produtos e pedidos</p>
                    </div>
                    
                    <div class="feature-item">
                        <i class="fas fa-mobile-alt"></i>
                        <h3>Responsivo</h3>
                        <p>Funciona perfeitamente em todos os dispositivos</p>
                    </div>
                </div>
            </section>
            
            <section class="about-section">
                <h2>Contato</h2>
                <p>
                    Entre em contato conosco:
                </p>
                <ul class="contact-list">
                    <li><i class="fas fa-envelope"></i> contato@techstore.com</li>
                    <li><i class="fas fa-phone"></i> (41) 3333-4444</li>
                    <li><i class="fas fa-map-marker-alt"></i> Curitiba, PR - Brasil</li>
                </ul>
            </section>
        </div>
    </div>
</div>

<style>
.about-page {
    padding: 2rem 0;
    min-height: 70vh;
}

.about-page h1 {
    text-align: center;
    margin-bottom: 2rem;
}

.about-content {
    max-width: 900px;
    margin: 0 auto;
}

.about-section {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.about-section h2 {
    color: var(--primary);
    margin-bottom: 1rem;
}

.about-section p {
    line-height: 1.8;
    color: #555;
    margin-bottom: 1rem;
}

.about-section ul {
    list-style: none;
    padding-left: 1rem;
}

.about-section ul li {
    padding: 0.5rem 0;
    color: #555;
}

.about-section ul li::before {
    content: "✓ ";
    color: var(--success);
    font-weight: bold;
    margin-right: 0.5rem;
}

.features-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.feature-item {
    text-align: center;
    padding: 1.5rem;
    background-color: var(--light);
    border-radius: 10px;
}

.feature-item i {
    font-size: 2.5rem;
    color: var(--primary);
    margin-bottom: 1rem;
}

.feature-item h3 {
    margin-bottom: 0.5rem;
}

.feature-item p {
    color: #777;
    font-size: 0.875rem;
}

.contact-list {
    list-style: none;
    padding: 0;
}

.contact-list li {
    padding: 0.75rem 0;
    font-size: 1.1rem;
}

.contact-list li i {
    color: var(--primary);
    margin-right: 1rem;
    width: 20px;
}

@media (max-width: 768px) {
    .features-list {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

$pageTitle = 'Contato - ' . SITE_NAME;
$success = false;

if (isPost()) {
    $nome = sanitize(post('nome'));
    $email = sanitize(post('email'));
    $assunto = sanitize(post('assunto'));
    $mensagem = sanitize(post('mensagem'));
    
    if (!empty($nome) && !empty($email) && !empty($assunto) && !empty($mensagem)) {
        // Aqui você pode implementar o envio de email ou salvar no banco
        $success = true;
        setSuccess('Mensagem enviada com sucesso! Entraremos em contato em breve.');
    } else {
        setError('Por favor, preencha todos os campos.');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="contact-page">
    <div class="container">
        <h1><i class="fas fa-envelope"></i> Entre em Contato</h1>
        
        <div class="contact-layout">
            <div class="contact-form-section">
                <h2>Envie sua Mensagem</h2>
                <p>Preencha o formulário abaixo e entraremos em contato o mais breve possível.</p>
                
                <form method="POST" action="" class="contact-form">
                    <div class="form-group">
                        <label for="nome">Nome Completo *</label>
                        <input type="text" id="nome" name="nome" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="assunto">Assunto *</label>
                        <input type="text" id="assunto" name="assunto" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="mensagem">Mensagem *</label>
                        <textarea id="mensagem" name="mensagem" class="form-control" rows="6" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Enviar Mensagem
                    </button>
                </form>
            </div>
            
            <div class="contact-info-section">
                <h2>Informações de Contato</h2>
                
                <div class="info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Endereço</h3>
                    <p>Curitiba, Paraná<br>Brasil</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-phone"></i>
                    <h3>Telefone</h3>
                    <p>(41) 3333-4444</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Email</h3>
                    <p>contato@techstore.com</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-clock"></i>
                    <h3>Horário de Atendimento</h3>
                    <p>Segunda a Sexta: 9h às 18h<br>Sábado: 9h às 13h</p>
                </div>
                
                <div class="social-media">
                    <h3>Redes Sociais</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.contact-page {
    padding: 2rem 0;
    min-height: 70vh;
}

.contact-page h1 {
    text-align: center;
    margin-bottom: 2rem;
}

.contact-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}

.contact-form-section,
.contact-info-section {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.contact-form-section h2,
.contact-info-section h2 {
    margin-bottom: 1rem;
    color: var(--primary);
}

.contact-form .form-group {
    margin-bottom: 1.5rem;
}

.contact-form label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: bold;
}

.contact-form .form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.info-card {
    margin-bottom: 1.5rem;
    padding: 1.5rem;
    background-color: var(--light);
    border-radius: 10px;
    text-align: center;
}

.info-card i {
    font-size: 2rem;
    color: var(--primary);
    margin-bottom: 0.5rem;
}

.info-card h3 {
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.info-card p {
    color: #555;
    line-height: 1.6;
}

.social-media {
    text-align: center;
    padding-top: 1rem;
    border-top: 2px solid #ddd;
}

.social-media h3 {
    margin-bottom: 1rem;
}

.social-icons {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.social-icons a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 50px;
    height: 50px;
    background-color: var(--primary);
    color: white;
    border-radius: 50%;
    font-size: 1.5rem;
    transition: transform 0.3s, background-color 0.3s;
}

.social-icons a:hover {
    transform: scale(1.1);
    background-color: var(--secondary);
}

@media (max-width: 968px) {
    .contact-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

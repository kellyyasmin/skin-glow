<?php
// =============================================
// 1. LÓGICA PHP: CONEXÃO E PROCESSAMENTO
// =============================================
session_start();
include 'conexao.php'; 

$msg_sucesso = '';
$msg_erro = '';

// --- LÓGICA DE REGISTRO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'])) {
    // ... (Sua Lógica de Registro, usando 'reg-email' e 'reg-senha') ...
    // Exemplo de como a variável de sucesso deve ser setada:
    // $msg_sucesso = "Cadastro realizado com sucesso! Você já pode fazer login."; 
}

// --- LÓGICA DE LOGIN ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && !isset($_POST['nome'])) {
    // ... (Sua Lógica de Login, usando 'email' e 'senha') ...
    // Exemplo de como a variável de erro deve ser setada:
    // $msg_erro = "Senha incorreta.";
}

$tituloPagina = "Login / Cadastro";
include 'header.php'; 
?>

<?php if (isset($msg_sucesso) && !empty($msg_sucesso)): ?>
    <div class="feedback-message success-message">
        <p><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg_sucesso) ?></p>
    </div>
<?php endif; ?>

<?php if (isset($msg_erro) && !empty($msg_erro)): ?>
    <div class="feedback-message error-message">
        <p><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($msg_erro) ?></p>
    </div>
<?php endif; ?>


<section class="login-page">
    
    <div class="login-image-side">
         
        <img src="images/3 slide.png" alt="Imagem de Creme e Mãos" class="login-main-img">
    </div>

    <div class="login-form-side">
        
        <div class="login-card"> 
            
            <div class="tabs-container">
                <a href="#" class="tab active" id="tab-login">Entrar</a>
                <a href="#" class="tab" id="tab-register">Registrar</a>
            </div>

            <h2 id="welcome-title" style="font-size: 1.8rem; color: #555; margin-bottom: 30px; text-align: center;">Bem-vinda(o) de volta!</h2>
            
            <form action="login.php" method="POST" id="login-form">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required>
                </div>

                <button type="submit" class="btn btn-primary" name="login" style="width: 100%; margin-top: 20px;">
                    Fazer Login
                </button>
                
                <p style="text-align: center; font-size: 0.9rem; margin-top: 15px;">
                    <a href="#">Esqueceu sua senha?</a>
                </p>
            </form>
            
            <form action="login.php" method="POST" id="register-form" class="hidden">
                
                <div class="form-group">
                    <label for="reg-nome">Nome Completo</label>
                    <input type="text" id="reg-nome" name="nome" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-email">E-mail</label>
                    <input type="email" id="reg-email" name="reg-email" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-senha">Criar Senha</label>
                    <input type="password" id="reg-senha" name="reg-senha" required>
                </div>

                <button type="submit" class="btn btn-primary" name="register" style="width: 100%; margin-top: 20px;">
                    Criar Conta
                </button>
            </form>
            
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabLogin = document.getElementById('tab-login');
    const tabRegister = document.getElementById('tab-register');
    const formLogin = document.getElementById('login-form');
    const formRegister = document.getElementById('register-form');
    const welcomeTitle = document.getElementById('welcome-title');

    function switchForm(target) {
        if (target === 'login') {
            tabLogin.classList.add('active');
            tabRegister.classList.remove('active');
            
            formLogin.classList.remove('hidden');
            formRegister.classList.add('hidden');
            
            welcomeTitle.textContent = "Bem-vinda(o) de volta!";
        } else if (target === 'register') {
            tabRegister.classList.add('active');
            tabLogin.classList.remove('active');
            
            formRegister.classList.remove('hidden');
            formLogin.classList.add('hidden');
            
            welcomeTitle.textContent = "Crie sua conta Skin Glow!";
        }
    }

    tabLogin.addEventListener('click', (e) => {
        e.preventDefault(); 
        switchForm('login');
    });

    tabRegister.addEventListener('click', (e) => {
        e.preventDefault(); 
        switchForm('register');
    });
    
    // Define o estado inicial: verifica se há erro de Registro para manter a aba ativa
    const showRegister = "<?= (isset($msg_erro) || isset($msg_sucesso)) && isset($_POST['nome']) ? 'true' : 'false' ?>" === 'true';

    if (showRegister) {
        switchForm('register');
    } else {
        switchForm('login');
    }
});
</script>

<?php 
// include 'footer.php'; 
?>
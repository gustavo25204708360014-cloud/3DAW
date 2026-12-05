<?php
session_start();
include "conexao.php";

$erro = "";

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    // Segurança: Prepared Statement contra SQL Injection
    $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Verifica se a conta está ativa
        if ($usuario['conta_ativa'] == 0) {
            $erro = "Sua conta está desativada. Entre em contato com o suporte.";
        } 
        // Verifica a senha criptografada
        elseif (password_verify($senha, $usuario['senha'])) {
            
            // Login com sucesso
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['id_nivel'] = $usuario['id_nivel'];
            $_SESSION['nome'] = $usuario['nome'];

            // Redirecionamento por nível
            if ($usuario['id_nivel'] == 1) {
                header("Location: admin/index.php");
            } else {
                header("Location: minhas_reservas.php");
            }
            exit;
            
        } else {
            $erro = "E-mail ou senha incorretos.";
        }
    } else {
        // Medida de segurança: mesma mensagem para e-mail não encontrado
        $erro = "E-mail ou senha incorretos.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hostel Base</title>
    <!-- Link para o CSS -->
    <link rel="stylesheet" href="css/login.css">
    <!-- FontAwesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">
            <div class="logo-icon"></div>
            <span>Hostel Base</span>
        </a>
        <a href="cadastro.php" class="btn-cadastro-topo">CADASTRO</a>
    </header>

    <main>
        <div class="login-card">
            <h1>Bem-vindo de volta!</h1>
            <p class="subtitle">Faça login para acessar sua conta</p>

            <!-- Exibição de Erros -->
            <?php if (!empty($erro)): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" required placeholder="seu@email.com" autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="senha" name="senha" required placeholder="Sua senha" autocomplete="current-password">
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="fas fa-eye" id="eye-icon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-entrar">Entrar</button>
                
                <a href="cadastro.php" class="link-cadastro">
                    Não possui conta ainda? <span>Cadastre-se</span>
                </a>
            </form>

            <div class="divider">ou logue com</div>

            <div class="social-login">
                <a href="#" class="social-btn google" title="Entrar com Google">
                    <i class="fab fa-google"></i>
                </a>
                <a href="#" class="social-btn facebook" title="Entrar com Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="social-btn instagram" title="Entrar com Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-col">
            <h3>Nós siga na:</h3>
            <div class="footer-social">
                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-whatsapp"></i>
            </div>
            <p style="margin-top: 20px;">Português (Brasil)</p>
        </div>
        <div class="footer-col">
            <h3>Institucional</h3>
            <a href="#">Sobre nós</a>
            <a href="#">Termos de Uso</a>
            <a href="#">Política de Privacidade</a>
        </div>
        <div class="footer-col">
            <h3>Ajuda</h3>
            <a href="#">Central de Ajuda</a>
            <a href="#">Cancelamentos</a>
            <a href="#">Fale Conosco</a>
        </div>
        <div class="footer-col">
            <h3>Parceiros</h3>
            <a href="#">Seja um Hostel</a>
            <a href="#">Anuncie aqui</a>
        </div>
    </footer>

    <!-- Script simples para mostrar/ocultar senha -->
    <script>
        function togglePassword() {
            const input = document.getElementById('senha');
            const icon = document.getElementById('eye-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
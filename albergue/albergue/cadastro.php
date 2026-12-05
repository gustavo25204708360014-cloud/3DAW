<?php
include "conexao.php";

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $cep = $_POST['cep'];
    $pais = $_POST['pais'];
    $estado = $_POST['estado'];
    $cidade = $_POST['cidade'];
    $bairro = $_POST['bairro'];
    $rua = $_POST['rua'];
    $numero = $_POST['numero'];
    $complemento = $_POST['complemento'];

    if ($nome == '' || $email == '' || $_POST['senha'] == '') {
        $erro = "Preencha os campos obrigatórios.";
    } elseif ($_POST['senha'] != $_POST['confirmar_senha']) {
        $erro = "As senhas não conferem.";
    } else {
        $sql = "SELECT * FROM usuarios WHERE email = '$email'";
        $resultado = mysqli_query($conexao, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            $erro = "E-mail já cadastrado.";
        } else {
            $sql = "INSERT INTO usuarios (id_nivel, nome, email, senha, telefone, conta_ativa)
                    VALUES (2, '$nome', '$email', '$senha', '$telefone', 1)";

            if (mysqli_query($conexao, $sql)) {
                $id_usuario = mysqli_insert_id($conexao);

                $sql = "INSERT INTO enderecos (id_usuario, cep, pais, estado, cidade, bairro, rua, numero, complemento)
                        VALUES ($id_usuario, '$cep', '$pais', '$estado', '$cidade', '$bairro', '$rua', '$numero', '$complemento')";

                if (mysqli_query($conexao, $sql)) {
                    $sucesso = "Cadastro realizado com sucesso.";
                } else {
                    $erro = "Erro ao cadastrar endereço.";
                }
            } else {
                $erro = "Erro ao cadastrar usuário.";
            }
        }
    }
} else {
    $erro = "Acesse esta página enviando o formulário.";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Hostel Base</title>
    <link rel="stylesheet" href="css/cadastro.css">
    <!-- FontAwesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">
            <div class="logo-icon"></div>
            <span>Hostel Base</span>
        </a>
        <a href="login.php" class="btn-cadastro-topo">Já tenho conta (Login)</a>
    </header>

    <main>
        <div class="cadastro-card">
            <h1>Crie sua conta</h1>
            <p class="subtitle">Preencha os dados abaixo para começar</p>

            <!-- Exibição de Erros -->
            <?php if (!empty($erro)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php endif; ?>

            <!-- Exibição de Sucesso -->
            <?php if (!empty($sucesso)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($sucesso); ?>
                    <br><br>
                    <a href="login.php" style="color: #155724; font-weight: bold; text-decoration: underline;">Ir para o Login</a>
                </div>
            <?php endif; ?>

            <!-- O formulário só aparece se não houver sucesso -->
            <?php if (empty($sucesso)): ?>
            <form action="cadastro.php" method="POST">
                
                <h3 class="section-title">Dados Pessoais</h3>
                
                <div class="form-group">
                    <label for="nome">Nome Completo *</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" id="nome" name="nome" required placeholder="Seu nome" value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">E-mail *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" required placeholder="seu@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="telefone">Celular</label>
                        <div class="input-wrapper">
                            <i class="fas fa-phone"></i>
                            <input type="text" id="telefone" name="telefone" placeholder="(11) 99999-9999" value="<?php echo isset($_POST['telefone']) ? htmlspecialchars($_POST['telefone']) : ''; ?>">
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="senha">Senha *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="senha" name="senha" required placeholder="Mínimo 6 caracteres">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirmar_senha">Confirmar Senha *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirmar_senha" name="confirmar_senha" required placeholder="Repita a senha">
                        </div>
                    </div>
                </div>

                <h3 class="section-title" style="margin-top: 30px;">Endereço</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="cep">CEP</label>
                        <input type="text" id="cep" name="cep" placeholder="00000-000" value="<?php echo isset($_POST['cep']) ? htmlspecialchars($_POST['cep']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="pais">País</label>
                        <input type="text" id="pais" name="pais" value="<?php echo isset($_POST['pais']) ? htmlspecialchars($_POST['pais']) : 'Brasil'; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <input type="text" id="estado" name="estado" placeholder="Ex: SP" value="<?php echo isset($_POST['estado']) ? htmlspecialchars($_POST['estado']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="cidade">Cidade</label>
                        <input type="text" id="cidade" name="cidade" placeholder="Sua cidade" value="<?php echo isset($_POST['cidade']) ? htmlspecialchars($_POST['cidade']) : ''; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="bairro">Bairro</label>
                        <input type="text" id="bairro" name="bairro" placeholder="Seu bairro" value="<?php echo isset($_POST['bairro']) ? htmlspecialchars($_POST['bairro']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="rua">Rua</label>
                        <input type="text" id="rua" name="rua" placeholder="Nome da rua" value="<?php echo isset($_POST['rua']) ? htmlspecialchars($_POST['rua']) : ''; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="max-width: 120px;">
                        <label for="numero">Número</label>
                        <input type="text" id="numero" name="numero" placeholder="123" value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="complemento">Complemento</label>
                        <input type="text" id="complemento" name="complemento" placeholder="Apto, Bloco, etc." value="<?php echo isset($_POST['complemento']) ? htmlspecialchars($_POST['complemento']) : ''; ?>">
                    </div>
                </div>

                <button type="submit" class="btn-cadastrar">Finalizar Cadastro</button>
                
                <a href="login.php" class="link-login">
                    Já possui uma conta? <span>Faça login</span>
                </a>
            </form>
            <?php endif; ?>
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

</body>
</html>
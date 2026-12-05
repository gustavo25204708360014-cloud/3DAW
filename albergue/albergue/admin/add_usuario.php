
<?php
include "../verificar_admin.php";
include "../conexao.php";

$mensagem = "";

// Busca os níveis de usuário
$sql_niveis = "SELECT * FROM niveis_usuario ORDER BY id_nivel";
$resultado_niveis = mysqli_query($conexao, $sql_niveis);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $senha = $_POST['senha'];
    $id_nivel = (int) $_POST['id_nivel'];

    if (
        empty($nome) ||
        empty($email) ||
        empty($senha) ||
        $id_nivel <= 0
    ) {
        $mensagem = "Preencha todos os campos obrigatórios.";
    } else {

        // Verifica se o e-mail já está cadastrado
        $sql_verificar = "SELECT id_usuario FROM usuarios
                          WHERE email = '$email'";

        $resultado_verificar = mysqli_query($conexao, $sql_verificar);

        if (mysqli_num_rows($resultado_verificar) > 0) {

            $mensagem = "Este e-mail já está cadastrado.";

        } else {

            // Criptografa a senha
            $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

            // Cadastra o usuário
            $sql = "INSERT INTO usuarios
                    (id_nivel, nome, email, senha, telefone, conta_ativa)
                    VALUES
                    ($id_nivel, '$nome', '$email', '$senha_criptografada',
                    '$telefone', 1)";

            if (mysqli_query($conexao, $sql)) {
                header("Location: usuarios.php");
                exit;
            } else {
                $mensagem = "Erro ao cadastrar usuário.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Usuário</title>

    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/admin_usuarios.css">
</head>
<body>

<aside class="admin-sidebar">

    <div class="sidebar-logo">
        <div class="logo-icon"></div>
        <span>Albergue</span>
    </div>

    <nav class="sidebar-menu">
        <a href="index.php" class="menu-item"><span>Dashboard</span></a>
        <a href="quartos.php" class="menu-item"><span>Quartos</span></a>
        <a href="reservas.php" class="menu-item"><span>Reservas</span></a>
        <a href="usuarios.php" class="menu-item active"><span>Usuários</span></a>
    </nav>

    <div class="sidebar-footer">
        <a href="../logout.php" class="btn-logout"><span>Sair</span></a>
    </div>

</aside>

<main class="admin-content">

    <header class="admin-header">
        <div>
            <h1>Adicionar usuário</h1>
            <p>Preencha os dados para cadastrar um novo usuário.</p>
        </div>

        <a href="usuarios.php" class="btn-voltar-usuario">Voltar</a>
    </header>

    <?php if ($mensagem != "") { ?>
        <div class="mensagem-usuario erro">
            <?php echo $mensagem; ?>
        </div>
    <?php } ?>

    <section class="admin-section">

        <form method="POST">

            <h2>Dados do usuário</h2>

            <div class="form-usuario-grid">

                <div class="campo-usuario">
                    <label>Nome completo</label>
                    <input
                        type="text"
                        name="nome"
                        value="<?php echo isset($nome) ? htmlspecialchars($nome) : ''; ?>"
                        required
                    >
                </div>

                <div class="campo-usuario">
                    <label>E-mail</label>
                    <input
                        type="email"
                        name="email"
                        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                        required
                    >
                </div>

                <div class="campo-usuario">
                    <label>Telefone</label>
                    <input
                        type="text"
                        name="telefone"
                        value="<?php echo isset($telefone) ? htmlspecialchars($telefone) : ''; ?>"
                    >
                </div>

                <div class="campo-usuario">
                    <label>Senha</label>
                    <input
                        type="password"
                        name="senha"
                        required
                    >
                </div>

                <div class="campo-usuario">
                    <label>Nível de acesso</label>

                    <select name="id_nivel" required>
                        <option value="">Selecione um nível</option>

                        <?php while ($nivel = mysqli_fetch_assoc($resultado_niveis)) { ?>

                            <option
                                value="<?php echo $nivel['id_nivel']; ?>"
                                <?php echo isset($id_nivel) && $id_nivel == $nivel['id_nivel'] ? 'selected' : ''; ?>
                            >
                                <?php echo htmlspecialchars($nivel['nome_nivel']); ?>
                            </option>

                        <?php } ?>

                    </select>
                </div>

            </div>

            <div class="acoes-form-usuario">

                <a href="usuarios.php" class="btn-cancelar-usuario">
                    Cancelar
                </a>

                <button type="submit" class="btn-salvar-usuario">
                    Cadastrar usuário
                </button>

            </div>

        </form>

    </section>

</main>

</body>
</html>

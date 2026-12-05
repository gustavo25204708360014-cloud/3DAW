
<?php
include "../verificar_admin.php";
include "../conexao.php";

$mensagem = "";

// Verifica se o ID foi informado
if (!isset($_GET['id'])) {
    header("Location: usuarios.php");
    exit;
}

$id_usuario = (int) $_GET['id'];

// Busca o usuário
$sql_usuario = "SELECT * FROM usuarios WHERE id_usuario = $id_usuario";
$resultado_usuario = mysqli_query($conexao, $sql_usuario);

if (mysqli_num_rows($resultado_usuario) == 0) {
    header("Location: usuarios.php");
    exit;
}

$usuario = mysqli_fetch_assoc($resultado_usuario);

// Busca os níveis de acesso
$sql_niveis = "SELECT * FROM niveis_usuario ORDER BY id_nivel";
$resultado_niveis = mysqli_query($conexao, $sql_niveis);

// Processa o formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $id_nivel = (int) $_POST['id_nivel'];
    $senha = $_POST['senha'];

    if (empty($nome) || empty($email) || $id_nivel <= 0) {

        $mensagem = "Preencha todos os campos obrigatórios.";

    } else {

        // Verifica se outro usuário já utiliza esse e-mail
        $sql_verificar = "SELECT id_usuario FROM usuarios
                          WHERE email = '$email'
                          AND id_usuario != $id_usuario";

        $resultado_verificar = mysqli_query($conexao, $sql_verificar);

        if (mysqli_num_rows($resultado_verificar) > 0) {

            $mensagem = "Este e-mail já está sendo utilizado por outro usuário.";

        } else {

            // Atualiza os dados sem alterar a senha
            $sql = "UPDATE usuarios SET
                    nome = '$nome',
                    email = '$email',
                    telefone = '$telefone',
                    id_nivel = $id_nivel
                    WHERE id_usuario = $id_usuario";

            mysqli_query($conexao, $sql);

            // Altera a senha somente se um novo valor foi informado
            if (!empty($senha)) {

                $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

                $sql_senha = "UPDATE usuarios SET
                              senha = '$senha_criptografada'
                              WHERE id_usuario = $id_usuario";

                mysqli_query($conexao, $sql_senha);
            }

            header("Location: usuarios.php");
            exit;
        }
    }

    // Mantém os dados digitados caso ocorra um erro
    $usuario['nome'] = $nome;
    $usuario['email'] = $email;
    $usuario['telefone'] = $telefone;
    $usuario['id_nivel'] = $id_nivel;
}

// Atualiza a lista de níveis para exibição
$resultado_niveis = mysqli_query($conexao, $sql_niveis);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>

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
            <h1>Editar usuário</h1>
            <p>Altere as informações e o nível de acesso do usuário.</p>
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
                        value="<?php echo htmlspecialchars($usuario['nome']); ?>"
                        required
                    >
                </div>

                <div class="campo-usuario">
                    <label>E-mail</label>
                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($usuario['email']); ?>"
                        required
                    >
                </div>

                <div class="campo-usuario">
                    <label>Telefone</label>
                    <input
                        type="text"
                        name="telefone"
                        value="<?php echo htmlspecialchars($usuario['telefone']); ?>"
                    >
                </div>

                <div class="campo-usuario">
                    <label>Nova senha</label>
                    <input
                        type="password"
                        name="senha"
                        placeholder="Deixe vazio para manter a senha atual"
                    >
                    <small>Preencha somente se quiser alterar a senha.</small>
                </div>

                <div class="campo-usuario">
                    <label>Nível de acesso</label>

                    <select name="id_nivel" required>

                        <?php while ($nivel = mysqli_fetch_assoc($resultado_niveis)) { ?>

                            <option
                                value="<?php echo $nivel['id_nivel']; ?>"
                                <?php echo $usuario['id_nivel'] == $nivel['id_nivel'] ? 'selected' : ''; ?>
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
                    Salvar alterações
                </button>

            </div>

        </form>

    </section>

</main>

</body>
</html>

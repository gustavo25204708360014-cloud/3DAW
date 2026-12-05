
<?php
include "../verificar_admin.php";
include "../conexao.php";

// Ativar ou desativar usuário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_usuario = (int) $_POST['id_usuario'];
    $acao = $_POST['acao'];

    if ($acao == 'ativar') {
        $sql = "UPDATE usuarios SET conta_ativa = 1
                WHERE id_usuario = $id_usuario";
    } elseif ($acao == 'desativar') {
        $sql = "UPDATE usuarios SET conta_ativa = 0
                WHERE id_usuario = $id_usuario";
    } else {
        die("Ação inválida.");
    }

    mysqli_query($conexao, $sql);

    header("Location: usuarios.php");
    exit;
}

// Busca os usuários e seus níveis de acesso
$sql = "SELECT u.*, n.nome_nivel
        FROM usuarios u
        INNER JOIN niveis_usuario n ON n.id_nivel = u.id_nivel
        ORDER BY u.nome";

$resultado = mysqli_query($conexao, $sql);

// Conta os usuários cadastrados
$sql_total = "SELECT COUNT(*) AS total FROM usuarios";
$resultado_total = mysqli_query($conexao, $sql_total);
$total_usuarios = mysqli_fetch_assoc($resultado_total)['total'];

// Conta os usuários ativos
$sql_ativos = "SELECT COUNT(*) AS total FROM usuarios
               WHERE conta_ativa = 1";
$resultado_ativos = mysqli_query($conexao, $sql_ativos);
$total_ativos = mysqli_fetch_assoc($resultado_ativos)['total'];

// Conta os usuários inativos
$total_inativos = $total_usuarios - $total_ativos;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários</title>

    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/admin_usuarios.css">
</head>
<body>

<aside class="admin-sidebar">

    <div class="sidebar-logo">
        <div class="logo-icon"></div>
        <span><strong>Hostel Base</strong>
</span>
    </div>

    <nav class="sidebar-menu">
        <a href="index.php" class="menu-item">
            <span>Dashboard</span>
        </a>

        <a href="quartos.php" class="menu-item">
            <span>Quartos</span>
        </a>

        <a href="reservas.php" class="menu-item">
            <span>Reservas</span>
        </a>

        <a href="usuarios.php" class="menu-item active">
            <span>Usuários</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="../logout.php" class="btn-logout">
            <span>Sair</span>
        </a>
    </div>

</aside>

<main class="admin-content">

    <header class="admin-header">
        <div>
            <h1>Usuários</h1>
            <p>Gerencie os usuários cadastrados no albergue.</p>
        </div>

        <a href="add_usuario.php" class="btn-adicionar">
            + Adicionar usuário
        </a>
    </header>

    <section class="metricas-grid">

        <div class="metrica-card">
            <div class="metrica-icon icon-laranja">👥</div>
            <div class="metrica-info">
                <span class="metrica-valor"><?php echo $total_usuarios; ?></span>
                <span class="metrica-label">Total de usuários</span>
            </div>
        </div>

        <div class="metrica-card">
            <div class="metrica-icon icon-verde">✓</div>
            <div class="metrica-info">
                <span class="metrica-valor"><?php echo $total_ativos; ?></span>
                <span class="metrica-label">Contas ativas</span>
            </div>
        </div>

        <div class="metrica-card">
            <div class="metrica-icon icon-amarelo">!</div>
            <div class="metrica-info">
                <span class="metrica-valor"><?php echo $total_inativos; ?></span>
                <span class="metrica-label">Contas inativas</span>
            </div>
        </div>

    </section>

    <section class="admin-section">

        <div class="section-header-admin">
            <h2>Usuários cadastrados</h2>
        </div>

        <div class="tabela-container">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Nível de acesso</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (mysqli_num_rows($resultado) > 0) { ?>

                        <?php while ($usuario = mysqli_fetch_assoc($resultado)) { ?>

                            <tr>

                                <td>#<?php echo $usuario['id_usuario']; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($usuario['nome']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($usuario['email']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($usuario['telefone']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($usuario['nome_nivel']); ?>
                                </td>

                                <td>
                                    <?php if ($usuario['conta_ativa'] == 1) { ?>
                                        <span class="usuario-status ativo">
                                            Ativa
                                        </span>
                                    <?php } else { ?>
                                        <span class="usuario-status inativo">
                                            Inativa
                                        </span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <div class="acoes-usuario">

                                        <a
                                            href="edit_usuario.php?id=<?php echo $usuario['id_usuario']; ?>"
                                            class="btn-usuario editar"
                                        >
                                            Editar
                                        </a>

                                        <form method="POST">

                                            <input
                                                type="hidden"
                                                name="id_usuario"
                                                value="<?php echo $usuario['id_usuario']; ?>"
                                            >

                                            <?php if ($usuario['conta_ativa'] == 1) { ?>

                                                <input type="hidden" name="acao" value="desativar">

                                                <button
                                                    type="submit"
                                                    class="btn-usuario desativar"
                                                    onclick="return confirm('Deseja realmente desativar esta conta?')"
                                                >
                                                    Desativar
                                                </button>

                                            <?php } else { ?>

                                                <input type="hidden" name="acao" value="ativar">

                                                <button
                                                    type="submit"
                                                    class="btn-usuario ativar"
                                                >
                                                    Ativar
                                                </button>

                                            <?php } ?>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Nenhum usuário cadastrado.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>

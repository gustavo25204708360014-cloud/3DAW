
<?php
include "../verificar_admin.php";
include "../conexao.php";

$mensagem = "";
$tipo_mensagem = "";

$sql = "SELECT q.*,
        COUNT(c.id_cama) AS total_camas,
        SUM(CASE WHEN c.status = 1 THEN 1 ELSE 0 END) AS camas_disponiveis,
        SUM(CASE WHEN c.status = 0 THEN 1 ELSE 0 END) AS camas_indisponiveis
        FROM quartos q
        LEFT JOIN camas c ON c.id_quarto = q.id_quarto
        GROUP BY q.id_quarto
        ORDER BY q.identificacao";

$resultado = mysqli_query($conexao, $sql);

$quartos = [];

while ($quarto = mysqli_fetch_assoc($resultado)) {
    $quartos[] = $quarto;
}

$total_quartos = count($quartos);
$soma_valores = 0;

foreach ($quartos as $q) {
    $soma_valores += $q['valor_diaria'];
}

$media_valor = $total_quartos > 0 ? $soma_valores / $total_quartos : 0;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Quartos - Admin</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/amin_quarttos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<aside class="admin-sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"></div>
        <span>Hostel Base</span>
    </div>

    <nav class="sidebar-menu">
        <a href="index.php" class="menu-item">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="quartos.php" class="menu-item active">
            <i class="fas fa-bed"></i> Gerenciar Quartos
        </a>
        <a href="reservas.php" class="menu-item">
            <i class="fas fa-calendar-check"></i> Reservas
        </a>
        <a href="usuarios.php" class="menu-item">
            <i class="fas fa-users"></i> Usuários
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="admin-info">
            <div class="admin-avatar"><i class="fas fa-user-shield"></i></div>
            <div>
                <span class="admin-nome"><?php echo htmlspecialchars($_SESSION['nome']); ?></span>
                <span class="admin-role">Administrador</span>
            </div>
        </div>
        <a href="../logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </div>
</aside>

<main class="admin-content">

    <div class="admin-header">
        <div>
            <h1>Gerenciar Quartos</h1>
            <p>Cadastre, edite e acompanhe os quartos e suas camas.</p>
        </div>

        <a href="add_quarto.php" class="btn-primary">
            <i class="fas fa-plus"></i> Adicionar Quarto
        </a>
    </div>

    <div class="metricas-grid">
        <div class="metrica-card">
            <div class="metrica-icon icon-laranja">
                <i class="fas fa-door-open"></i>
            </div>
            <div class="metrica-info">
                <span class="metrica-valor"><?php echo $total_quartos; ?></span>
                <span class="metrica-label">Total de Quartos</span>
            </div>
        </div>

        <div class="metrica-card destaque-receita">
            <div class="metrica-icon icon-dinheiro">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="metrica-info">
                <span class="metrica-valor">
                    R$ <?php echo number_format($media_valor, 2, ',', '.'); ?>
                </span>
                <span class="metrica-label">Média da Diária</span>
            </div>
        </div>
    </div>

    <div class="admin-section">
        <div class="section-header-admin">
            <h2><i class="fas fa-list"></i> Lista de Quartos</h2>
        </div>

        <div class="tabela-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Identificação</th>
                        <th>Andar</th>
                        <th>Diária</th>
                        <th>Total de Camas</th>
                        <th>Disponíveis</th>
                        <th>Indisponíveis</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($quartos)): ?>
                        <tr>
                            <td colspan="9" class="text-center">
                                Nenhum quarto cadastrado.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($quartos as $quarto): ?>
                            <tr>
                                <td>
                                    <strong>#<?php echo $quarto['id_quarto']; ?></strong>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($quarto['identificacao']); ?>
                                </td>

                                <td>
                                    <?php echo $quarto['andar']; ?>º
                                </td>

                                <!-- <td class="td-descricao">
                                    <?php echo htmlspecialchars($quarto['descricao']); ?>
                                </td> -->

                                <td class="td-valor">
                                    R$ <?php echo number_format($quarto['valor_diaria'], 2, ',', '.'); ?>
                                </td>

                                <td>
                                    <?php echo $quarto['total_camas']; ?>
                                </td>

                                <td>
                                    <?php echo $quarto['camas_disponiveis']; ?>
                                </td>

                                <td>
                                    <?php echo $quarto['camas_indisponiveis']; ?>
                                </td>

                                <td>
                                    <div class="acoes-tabela">

                                        <a href="../detalhes_quarto.php?id=<?php echo $quarto['id_quarto']; ?>"
                                           target="_blank"
                                           class="btn-acao btn-visualizar"
                                           title="Visualizar">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="edit_quarto.php?id=<?php echo $quarto['id_quarto']; ?>"
                                           class="btn-acao btn-editar"
                                           title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="exc_quarto.php?id=<?php echo $quarto['id_quarto']; ?>"
                                           class="btn-acao btn-excluir"
                                           title="Excluir">
                                            <i class="fas fa-trash"></i>
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

</body>
</html>

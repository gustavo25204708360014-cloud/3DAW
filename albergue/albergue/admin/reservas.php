<?php
include "../verificar_admin.php";
include "../conexao.php";

$mensagem = "";
$tipo_mensagem = "";

// --- PROCESSAMENTO DO FORMULÁRIO (SEU BACK-END ORIGINAL) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_reserva = (int) $_POST['id_reserva'];
    $status = $_POST['status'];
    $sql = "UPDATE reservas SET status = '$status' WHERE id_reserva = $id_reserva";

    if (mysqli_query($conexao, $sql)) {
        $mensagem = "Situação da reserva atualizada com sucesso!";
        $tipo_mensagem = "sucesso";
    } else {
        $mensagem = "Erro ao atualizar reserva.";
        $tipo_mensagem = "erro";
    }
}

// --- BUSCA DE RESERVAS ---
$sql = "SELECT r.*, u.nome, u.email FROM reservas r
        INNER JOIN usuarios u ON u.id_usuario = r.id_usuario
        ORDER BY r.data_reserva DESC";
$resultado = mysqli_query($conexao, $sql);

$reservas = [];
while ($reserva = mysqli_fetch_assoc($resultado)) {
    $reservas[] = $reserva;
}

// --- BUSCA DE MÉTRICAS PARA OS CARDS ---
$total_reservas = count($reservas);
$pendentes = 0;
$confirmadas = 0;
$canceladas = 0;
$receita = 0;

foreach ($reservas as $r) {
    if ($r['status'] == 'pendente') $pendentes++;
    if ($r['status'] == 'confirmada') {
        $confirmadas++;
        $receita += $r['valor_total'];
    }
    if ($r['status'] == 'concluida') {
        $receita += $r['valor_total'];
    }
    if ($r['status'] == 'cancelada') $canceladas++;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Reservas - Admin</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Sidebar do Admin -->
    <aside class="admin-sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon"></div>
            <span>Hostel Base</span>
        </div>

        <nav class="sidebar-menu">
            <a href="index.php" class="menu-item">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="quartos.php" class="menu-item">
                <i class="fas fa-bed"></i> Gerenciar Quartos
            </a>
            <a href="reservas.php" class="menu-item active">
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
            <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Sair</a>
        </div>
    </aside>

    <!-- Conteúdo Principal -->
    <main class="admin-content">
        
      
  

        <!-- Tabela de Reservas -->
        <div class="admin-section">
            <div class="section-header-admin">
                <h2><i class="fas fa-list"></i> Todas as Reservas</h2>
            </div>

            <div class="tabela-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>E-mail</th>
                            <th>Entrada</th>
                            <th>Saída</th>
                            <th>Valor</th>
                            <th>Status Atual</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reservas)): ?>
                            <tr>
                                <td colspan="8" class="text-center">Nenhuma reserva registrada ainda.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reservas as $reserva): ?>
                                <tr>
                                    <td><strong>#<?php echo $reserva['id_reserva']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($reserva['nome']); ?></td>
                                    <td class="td-email"><?php echo htmlspecialchars($reserva['email']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($reserva['data_entrada'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($reserva['data_saida'])); ?></td>
                                    <td class="td-valor">R$ <?php echo number_format($reserva['valor_total'], 2, ',', '.'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $reserva['status']; ?>">
                                            <?php echo ucfirst($reserva['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <!-- Formulário inline para atualizar o status -->
                                        <form action="reservas.php" method="POST" class="form-status">
                                            <input type="hidden" name="id_reserva" value="<?php echo $reserva['id_reserva']; ?>">
                                            <select name="status" class="select-status" onchange="this.form.submit()">
                                                <option value="pendente" <?php if ($reserva['status'] == 'pendente') echo 'selected'; ?>>Pendente</option>
                                                <option value="confirmada" <?php if ($reserva['status'] == 'confirmada') echo 'selected'; ?>>Confirmada</option>
                                                <option value="concluida" <?php if ($reserva['status'] == 'concluida') echo 'selected'; ?>>Concluída</option>
                                                <option value="cancelada" <?php if ($reserva['status'] == 'cancelada') echo 'selected'; ?>>Cancelada</option>
                                            </select>
                                        </form>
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
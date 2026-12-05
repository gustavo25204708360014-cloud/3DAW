<?php
session_start();
include "../conexao.php"; // Caminho relativo, pois estamos dentro de /admin/

// --- PROTEÇÃO: Apenas admins podem acessar ---
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_nivel'] != 1) {
    header("Location: ../login.php");
    exit;
}

$nome_admin = $_SESSION['nome'];

// --- BUSCA DE MÉTRICAS PARA O DASHBOARD ---

// Total de Quartos
$total_quartos = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM quartos"))['total'];

// Total de Camas Ativas
$total_camas = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM camas WHERE status = 1"))['total'];

// Total de Reservas (todas)
$total_reservas = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM reservas"))['total'];

// Reservas Pendentes (aguardando confirmação)
$reservas_pendentes = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM reservas WHERE status = 'pendente'"))['total'];

// Receita Total (soma de reservas confirmadas/concluídas)
$receita_total = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT SUM(valor_total) AS total FROM reservas WHERE status IN ('confirmada', 'concluida')"))['total'];
if (!$receita_total) $receita_total = 0;

// Total de Usuários (clientes, id_nivel = 2)
$total_usuarios = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM usuarios WHERE id_nivel = 2"))['total'];

// --- ÚLTIMAS RESERVAS ---
$sql_ultimas = "SELECT r.*, u.nome AS nome_usuario 
                FROM reservas r 
                INNER JOIN usuarios u ON u.id_usuario = r.id_usuario 
                ORDER BY r.data_reserva DESC LIMIT 5";
$res_ultimas = mysqli_query($conexao, $sql_ultimas);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Hostel Base</title>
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
            <a href="index.php" class="menu-item active">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="quartos.php" class="menu-item">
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
                    <span class="admin-nome"><?php echo htmlspecialchars($nome_admin); ?></span>
                    <span class="admin-role">Administrador</span>
                </div>
            </div>
            <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Sair</a>
        </div>
    </aside>

    <!-- Conteúdo Principal -->
    <main class="admin-content">
        
        <div class="admin-header">
            <div>
                <h1>Dashboard</h1>
                <p>Bem-vindo de volta, <?php echo htmlspecialchars($nome_admin); ?>!</p>
            </div>
            <a href="../index.php" class="btn-ver-site"><i class="fas fa-external-link-alt"></i> Ver Site</a>
        </div>

        <!-- Cards de Métricas -->
        <div class="metricas-grid">
            <div class="metrica-card">
                <div class="metrica-icon icon-laranja"><i class="fas fa-door-open"></i></div>
                <div class="metrica-info">
                    <span class="metrica-valor"><?php echo $total_quartos; ?></span>
                    <span class="metrica-label">Quartos</span>
                </div>
            </div>

            <div class="metrica-card">
                <div class="metrica-icon icon-azul"><i class="fas fa-bed"></i></div>
                <div class="metrica-info">
                    <span class="metrica-valor"><?php echo $total_camas; ?></span>
                    <span class="metrica-label">Camas Ativas</span>
                </div>
            </div>

            <div class="metrica-card">
                <div class="metrica-icon icon-verde"><i class="fas fa-calendar-check"></i></div>
                <div class="metrica-info">
                    <span class="metrica-valor"><?php echo $total_reservas; ?></span>
                    <span class="metrica-label">Reservas Totais</span>
                </div>
            </div>

            <div class="metrica-card">
                <div class="metrica-icon icon-amarelo"><i class="fas fa-clock"></i></div>
                <div class="metrica-info">
                    <span class="metrica-valor"><?php echo $reservas_pendentes; ?></span>
                    <span class="metrica-label">Pendentes</span>
                </div>
            </div>

            <div class="metrica-card">
                <div class="metrica-icon icon-roxo"><i class="fas fa-users"></i></div>
                <div class="metrica-info">
                    <span class="metrica-valor"><?php echo $total_usuarios; ?></span>
                    <span class="metrica-label">Clientes</span>
                </div>
            </div>

            <div class="metrica-card destaque-receita">
                <div class="metrica-icon icon-dinheiro"><i class="fas fa-dollar-sign"></i></div>
                <div class="metrica-info">
                    <span class="metrica-valor">R$ <?php echo number_format($receita_total, 2, ',', '.'); ?></span>
                    <span class="metrica-label">Receita Total</span>
                </div>
            </div>
        </div>

        <!-- Últimas Reservas -->
        <div class="admin-section">
            <div class="section-header-admin">
                <h2><i class="fas fa-history"></i> Últimas Reservas</h2>
                <a href="reservas.php" class="link-ver-todas">Ver todas <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="tabela-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Entrada</th>
                            <th>Saída</th>
                            <th>Valor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($res_ultimas) == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center">Nenhuma reserva registrada ainda.</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($r = mysqli_fetch_assoc($res_ultimas)): ?>
                                <tr>
                                    <td><strong>#<?php echo $r['id_reserva']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($r['nome_usuario']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($r['data_entrada'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($r['data_saida'])); ?></td>
                                    <td>R$ <?php echo number_format($r['valor_total'], 2, ',', '.'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $r['status']; ?>">
                                            <?php echo ucfirst($r['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>
<?php
session_start();
include "conexao.php";

if (!isset($_SESSION['id_usuario'])) {
    die("Faça login para consultar suas reservas.");
}

$id_usuario = (int) $_SESSION['id_usuario'];
$mensagem = "";
$tipo_mensagem = ""; // 'sucesso' ou 'erro'
$reservas = [];

// --- LÓGICA DE CANCELAMENTO (SEU BACK-END ORIGINAL) ---
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['cancelar'])) {
    $id_reserva = (int) $_GET['cancelar'];
    $sql = "UPDATE reservas SET status = 'cancelada'
            WHERE id_reserva = $id_reserva AND id_usuario = $id_usuario";

    if (mysqli_query($conexao, $sql)) {
        $mensagem = "Reserva cancelada, caso ela pertença à sua conta.";
        $tipo_mensagem = "sucesso";
    } else {
        $mensagem = "Erro ao cancelar reserva.";
        $tipo_mensagem = "erro";
    }
}

// --- BUSCA DE DADOS PARA EXIBIÇÃO ---
// Busca dados do usuário para a sidebar
$sql_user = "SELECT * FROM usuarios WHERE id_usuario = $id_usuario";
$usuario = mysqli_fetch_assoc(mysqli_query($conexao, $sql_user));

// Busca as reservas do usuário
$sql = "SELECT * FROM reservas WHERE id_usuario = $id_usuario ORDER BY data_reserva DESC";
$resultado = mysqli_query($conexao, $sql);

while ($reserva = mysqli_fetch_assoc($resultado)) {
    $reservas[] = $reserva; 
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Reservas - Hostel Base</title>
    <link rel="stylesheet" href="css/minhas_reservas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Header Sólido -->
    <header class="header-solid">
        <a href="index.php" class="logo">
            <div class="logo-icon"></div>
            <span>Hostel Base</span>
        </a>
        <nav class="nav-links">
            <a href="index.php">Início</a>
            <a href="quartos.php">Quartos</a>
            <a href="perfil.php">Meu Perfil</a>
        </nav>
    </header>

    <main class="dashboard-container">
        
        <!-- =========================================
             SIDEBAR DO USUÁRIO (Igual ao Perfil)
             ========================================= -->
        <aside class="sidebar">
            <div class="user-summary">
                <div class="avatar-large">
                    <i class="fas fa-user"></i>
                </div>
                <h2><?php echo htmlspecialchars($usuario['nome']); ?></h2>
                <p><?php echo htmlspecialchars($usuario['email']); ?></p>
            </div>

            <nav class="sidebar-menu">
                <a href="perfil.php" class="menu-item">
                    <i class="fas fa-user-circle"></i> Meus Dados
                </a>
                <a href="minhas_reservas.php" class="menu-item active">
                    <i class="fas fa-bed"></i> Minhas Reservas
                </a>
                <a href="logout.php" class="menu-item logout">
                    <i class="fas fa-sign-out-alt"></i> Sair
                </a>
            </nav>
        </aside>

        <!-- =========================================
             CONTEÚDO PRINCIPAL
             ========================================= -->
        <div class="content-area">
            
            <div class="content-header">
                <div>
                    <h1>Minhas Reservas</h1>
                    <p class="subtitle">Acompanhe o status das suas estadias no Hostel Base.</p>
                </div>
            </div>

            <!-- Alerta de Feedback -->
            <?php if (!empty($mensagem)): ?>
                <div class="alert alert-<?php echo $tipo_mensagem; ?>">
                    <i class="fas <?php echo $tipo_mensagem == 'sucesso' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>

            <!-- Lista de Reservas -->
            <div class="reservas-lista">
                <?php if (empty($reservas)): ?>
                    
                    <div class="empty-state">
                        <i class="fas fa-bed"></i>
                        <h2>Nenhuma reserva encontrada</h2>
                        <p>Você ainda não fez nenhuma reserva. Que tal explorar nossos quartos?</p>
                        <a href="quartos.php" class="btn-primary">Explorar Quartos</a>
                    </div>

                <?php else: ?>
                    
                    <?php foreach ($reservas as $reserva): ?>
                        
                        <?php 
                            // Define a cor e o ícone baseado no status
                            $status_class = 'status-pendente';
                            $status_icon = 'fa-clock';
                            
                            if ($reserva['status'] == 'confirmada') {
                                $status_class = 'status-confirmada';
                                $status_icon = 'fa-check';
                            } elseif ($reserva['status'] == 'cancelada') {
                                $status_class = 'status-cancelada';
                                $status_icon = 'fa-times';
                            } elseif ($reserva['status'] == 'concluida') {
                                $status_class = 'status-concluida';
                                $status_icon = 'fa-flag-checkered';
                            }
                        ?>

                        <div class="reserva-card <?php echo $status_class; ?>">
                            <!-- Imagem lateral do quarto -->
                            <div class="reserva-img" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=400&auto=format&fit=crop');">
                            </div>
                            
                            <div class="reserva-info">
                                <div class="reserva-topo">
                                    <h3>Reserva #<?php echo $reserva['id_reserva']; ?></h3>
                                    <span class="status-badge">
                                        <i class="fas <?php echo $status_icon; ?>"></i> 
                                        <?php echo ucfirst(htmlspecialchars($reserva['status'])); ?>
                                    </span>
                                </div>

                                <div class="reserva-detalhes">
                                    <div class="detalhe-item">
                                        <span class="detalhe-label">Check-in</span>
                                        <span class="detalhe-valor"><i class="far fa-calendar-alt"></i> <?php echo date('d/m/Y', strtotime($reserva['data_entrada'])); ?></span>
                                    </div>
                                    <div class="detalhe-item">
                                        <span class="detalhe-label">Check-out</span>
                                        <span class="detalhe-valor"><i class="far fa-calendar-alt"></i> <?php echo date('d/m/Y', strtotime($reserva['data_saida'])); ?></span>
                                    </div>
                                    <div class="detalhe-item">
                                        <span class="detalhe-label">Valor Total</span>
                                        <span class="detalhe-valor preco">R$ <?php echo number_format($reserva['valor_total'], 2, ',', '.'); ?></span>
                                    </div>
                                </div>

                                <div class="reserva-acoes">
                                    <?php if ($reserva['status'] == 'pendente' || $reserva['status'] == 'confirmada'): ?>
                                        <a href="minhas_reservas.php?cancelar=<?php echo $reserva['id_reserva']; ?>" 
                                           class="btn-cancelar"
                                           onclick="return confirm('Tem certeza que deseja cancelar esta reserva?');">
                                            <i class="fas fa-times-circle"></i> Cancelar Reserva
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Nenhuma ação disponível</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                    
                <?php endif; ?>
            </div>

        </div>
    </main>

    <footer>
        <div class="footer-col">
            <h3>Hostel Base</h3>
            <p>Sua casa longe de casa.</p>
            <div class="footer-social">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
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
            <h3>Pagamento</h3>
            <p>Cartão de crédito</p>
            <p>PIX</p>
            <p>Boleto</p>
        </div>
    </footer>

</body>
</html>
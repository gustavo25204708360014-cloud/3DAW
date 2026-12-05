<?php
session_start();
include "conexao.php";

if (!isset($_SESSION['id_usuario'])) {
    die("Faça login para acessar seu perfil.");
}

$id_usuario = (int) $_SESSION['id_usuario'];
$mensagem = "";
$tipo_mensagem = "";

// --- PROCESSAMENTO DO FORMULÁRIO (SEU BACK-END ORIGINAL) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', telefone = '$telefone'
            WHERE id_usuario = $id_usuario";

    if (mysqli_query($conexao, $sql)) {
        if (!empty($_POST['nova_senha'])) {
            $senha = password_hash($_POST['nova_senha'], PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET senha = '$senha' WHERE id_usuario = $id_usuario";
            mysqli_query($conexao, $sql);
        }
        $mensagem = "Perfil atualizado com sucesso!";
        $tipo_mensagem = "sucesso";
    } else {
        $mensagem = "Erro ao atualizar perfil.";
        $tipo_mensagem = "erro";
    }
}

// --- BUSCA DE DADOS ---
$sql_user = "SELECT * FROM usuarios WHERE id_usuario = $id_usuario";
$usuario = mysqli_fetch_assoc(mysqli_query($conexao, $sql_user));

$sql_endereco = "SELECT * FROM enderecos WHERE id_usuario = $id_usuario";
$endereco = mysqli_fetch_assoc(mysqli_query($conexao, $sql_endereco));

$sql_reservas = "SELECT * FROM reservas WHERE id_usuario = $id_usuario ORDER BY data_reserva DESC LIMIT 3";
$res_reservas = mysqli_query($conexao, $sql_reservas);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Hostel Base</title>
    <link rel="stylesheet" href="css/perfil.css">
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
            <a href="perfil.php" class="active">Meu Perfil</a>
        </nav>
    </header>

    <main class="dashboard-container">
        
        <!-- =========================================
             SIDEBAR DO USUÁRIO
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
                <a href="perfil.php" class="menu-item active">
                    <i class="fas fa-user-circle"></i> Meus Dados
                </a>
                <a href="minhas_reservas.php" class="menu-item">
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
            
            <!-- Alerta de Feedback -->
            <?php if (!empty($mensagem)): ?>
                <div class="alert alert-<?php echo $tipo_mensagem; ?>">
                    <i class="fas <?php echo $tipo_mensagem == 'sucesso' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>

            <!-- Abas (Visualização / Edição) -->
            <div class="content-header">
                <h1>Meus Dados</h1>
                <div class="tab-buttons">
                    <button class="tab-btn active" id="btn-visualizar" onclick="mudarAba('visualizar')">Visualizar</button>
                    <button class="tab-btn" id="btn-editar" onclick="mudarAba('editar')">Editar</button>
                </div>
            </div>

            <!-- MODO VISUALIZAÇÃO -->
            <div id="aba-visualizar" class="aba-conteudo">
                
                <div class="info-card">
                    <h3 class="card-title"><i class="fas fa-id-card"></i> Dados Pessoais</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Nome Completo</span>
                            <span class="info-valor"><?php echo htmlspecialchars($usuario['nome']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">E-mail</span>
                            <span class="info-valor"><?php echo htmlspecialchars($usuario['email']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Telefone</span>
                            <span class="info-valor"><?php echo htmlspecialchars($usuario['telefone']); ?></span>
                        </div>
                    </div>
                </div>

                <div class="info-card">
                    <h3 class="card-title"><i class="fas fa-map-marker-alt"></i> Endereço</h3>
                    <?php if ($endereco): ?>
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="info-label">CEP</span>
                                <span class="info-valor"><?php echo htmlspecialchars($endereco['cep']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">País</span>
                                <span class="info-valor"><?php echo htmlspecialchars($endereco['pais']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Estado</span>
                                <span class="info-valor"><?php echo htmlspecialchars($endereco['estado']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Cidade</span>
                                <span class="info-valor"><?php echo htmlspecialchars($endereco['cidade']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Bairro</span>
                                <span class="info-valor"><?php echo htmlspecialchars($endereco['bairro']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Rua / Número</span>
                                <span class="info-valor"><?php echo htmlspecialchars($endereco['rua']); ?>, <?php echo htmlspecialchars($endereco['numero']); ?></span>
                            </div>
                            <div class="info-item full-width">
                                <span class="info-label">Complemento</span>
                                <span class="info-valor"><?php echo htmlspecialchars($endereco['complemento']); ?></span>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="sem-dados">Nenhum endereço cadastrado.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- MODO EDIÇÃO -->
            <div id="aba-editar" class="aba-conteudo" style="display: none;">
                <div class="info-card">
                    <form action="perfil.php" method="POST">
                        <h3 class="card-title"><i class="fas fa-edit"></i> Editar Dados</h3>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nome Completo</label>
                                <input type="text" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>E-mail</label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Telefone</label>
                                <input type="text" name="telefone" value="<?php echo htmlspecialchars($usuario['telefone']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Nova Senha (opcional)</label>
                                <input type="password" name="nova_senha" placeholder="Deixe em branco para manter">
                            </div>
                        </div>

                        <p class="aviso-endereco">
                            <i class="fas fa-info-circle"></i> Para alterar o endereço, entre em contato com o suporte.
                        </p>

                        <div class="form-actions">
                            <button type="button" class="btn-cancelar" onclick="mudarAba('visualizar')">Cancelar</button>
                            <button type="submit" class="btn-salvar">Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ÚLTIMAS RESERVAS -->
            <div class="content-header" style="margin-top: 50px;">
                <h1>Últimas Reservas</h1>
                <a href="minhas_reservas.php" class="link-ver-todas">Ver todas <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="reservas-grid">
                <?php if (mysqli_num_rows($res_reservas) == 0): ?>
                    <div class="empty-reservas">
                        <i class="fas fa-bed"></i>
                        <p>Você ainda não possui reservas.</p>
                        <a href="quartos.php" class="btn-reservar-agora">Explorar Quartos</a>
                    </div>
                <?php else: ?>
                    <?php while ($reserva = mysqli_fetch_assoc($res_reservas)): ?>
                        <div class="reserva-card">
                            <div class="reserva-img" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=400&auto=format&fit=crop');"></div>
                            <div class="reserva-body">
                                <div class="reserva-header">
                                    <h4>Reserva #<?php echo $reserva['id_reserva']; ?></h4>
                                    <span class="status-badge status-<?php echo $reserva['status']; ?>">
                                        <?php echo ucfirst($reserva['status']); ?>
                                    </span>
                                </div>
                                <p class="reserva-datas">
                                    <i class="far fa-calendar-alt"></i> 
                                    <?php echo date('d/m', strtotime($reserva['data_entrada'])); ?> - <?php echo date('d/m', strtotime($reserva['data_saida'])); ?>
                                </p>
                                <div class="reserva-footer">
                                    <span class="preco">R$ <?php echo number_format($reserva['valor_total'], 2, ',', '.'); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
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

    <script>
        function mudarAba(aba) {
            const vis = document.getElementById('aba-visualizar');
            const edi = document.getElementById('aba-editar');
            const btnVis = document.getElementById('btn-visualizar');
            const btnEdi = document.getElementById('btn-editar');

            if (aba === 'visualizar') {
                vis.style.display = 'block';
                edi.style.display = 'none';
                btnVis.classList.add('active');
                btnEdi.classList.remove('active');
            } else {
                vis.style.display = 'none';
                edi.style.display = 'block';
                btnEdi.classList.add('active');
                btnVis.classList.remove('active');
            }
        }
    </script>
</body>
</html>
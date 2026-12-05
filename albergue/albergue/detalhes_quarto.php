<?php
include "verificar_login.php"; // Mantenha se quiser exigir login para reservar
include "conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
    $id_quarto = (int) $_GET['id'];

    // --- SUA QUERY ORIGINAL: Dados do Quarto ---
    $sql = "SELECT q.*, cq.banheiro, cq.geladeira, cq.acessivel,
            cq.ar_condicionado, cq.descricao AS descricao_caracteristicas
            FROM quartos q
            LEFT JOIN caracteristicas_quarto cq ON cq.id_quarto = q.id_quarto
            WHERE q.id_quarto = $id_quarto";
    $resultado = mysqli_query($conexao, $sql);
    $quarto = mysqli_fetch_assoc($resultado);

    if (!$quarto) {
        die("Quarto não encontrado.");
    }

    // --- SUA QUERY ORIGINAL: Camas Disponíveis ---
    $sql_camas = "SELECT * FROM camas WHERE id_quarto = $id_quarto AND status = 1";
    $res_camas = mysqli_query($conexao, $sql_camas);
    
    $camas = [];
    while ($cama = mysqli_fetch_assoc($res_camas)) {
        $camas[] = $cama;
    }
} else {
    die("ID do quarto não informado.");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($quarto['identificacao']); ?> - Hostel Base</title>
    <link rel="stylesheet" href="css/detalhes_quarto.css">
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
            <a href="quartos.php" class="active">Quartos</a>
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <a href="perfil.php" class="btn-nav">Meu Perfil</a>
            <?php else: ?>
                <a href="login.php" class="btn-nav-outline">Entrar</a>
                <a href="cadastro.php" class="btn-nav">Cadastrar</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="detalhes-container">
        
        <!-- =========================================
             GALERIA DE FOTOS
             ========================================= -->
        <section class="galeria-section">
            <div class="galeria-grid">
                <div class="foto-principal" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=1200&auto=format&fit=crop');"></div>
                <div class="foto-secundaria" style="background-image: url('https://images.unsplash.com/photo-1566665797739-1674de7a421a?q=80&w=600&auto=format&fit=crop');"></div>
                <div class="foto-secundaria" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=600&auto=format&fit=crop');"></div>
                <div class="foto-secundaria" style="background-image: url('https://images.unsplash.com/photo-1555854877-bab0e564b8d5?q=80&w=600&auto=format&fit=crop');"></div>
                <div class="foto-secundaria" style="background-image: url('https://images.unsplash.com/photo-1595576508898-0ad5c879a061?q=80&w=600&auto=format&fit=crop');"></div>
            </div>
        </section>

        <!-- =========================================
             CONTEÚDO PRINCIPAL (INFO + RESERVA)
             ========================================= -->
        <div class="conteudo-grid">
            
            <!-- Coluna da Esquerda: Informações -->
            <div class="info-quarto">
                <div class="quarto-header">
                    <div>
                        <span class="section-subtitle">Acomodação</span>
                        <h1><?php echo htmlspecialchars($quarto['identificacao']); ?></h1>
                    </div>
                    <span class="badge-nota"><i class="fas fa-star"></i> 7.2</span>
                </div>

                <p class="descricao-principal">
                    <?php echo htmlspecialchars($quarto['descricao']); ?>
                </p>

                <!-- Comodidades (Ícones) -->
                <h2 class="section-title-detalhes">Comodidades do quarto</h2>
                <div class="comodidades-grid">
                    <?php if ($quarto['banheiro']): ?>
                        <div class="comodidade-item"><i class="fas fa-shower"></i> Banheiro Privativo</div>
                    <?php endif; ?>
                    
                    <?php if ($quarto['geladeira']): ?>
                        <div class="comodidade-item"><i class="fas fa-snowflake"></i> Geladeira</div>
                    <?php endif; ?>
                    
                    <?php if ($quarto['ar_condicionado']): ?>
                        <div class="comodidade-item"><i class="fas fa-wind"></i> Ar-condicionado</div>
                    <?php endif; ?>
                    
                    <?php if ($quarto['acessivel']): ?>
                        <div class="comodidade-item"><i class="fab fa-accessible-icon"></i> Acessível</div>
                    <?php endif; ?>
                    
                    <div class="comodidade-item"><i class="fas fa-wifi"></i> Wi-Fi Grátis</div>
                    <div class="comodidade-item"><i class="fas fa-coffee"></i> Café da manhã</div>
                </div>

                <!-- CARACTERÍSTICAS DO QUARTO (Descrição vinda do banco) -->
                <?php if (!empty($quarto['descricao_caracteristicas'])): ?>
                    <h2 class="section-title-detalhes">Características do Quarto</h2>
                    <div class="caracteristicas-box">
                        <div class="caracteristicas-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="caracteristicas-texto">
                            <p><?php echo nl2br(htmlspecialchars($quarto['descricao_caracteristicas'])); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Camas Disponíveis -->
                <h2 class="section-title-detalhes">Camas disponíveis</h2>
                <div class="camas-lista">
                    <?php if (empty($camas)): ?>
                        <p class="sem-camas">Nenhuma cama disponível no momento.</p>
                    <?php else: ?>
                        <?php foreach ($camas as $cama): ?>
                            <div class="cama-card">
                                <div class="cama-icon"><i class="fas fa-bed"></i></div>
                                <div class="cama-info">
                                    <h4><?php echo htmlspecialchars($cama['identificacao']); ?></h4>
                                    <span class="cama-status"><i class="fas fa-check-circle"></i> Disponível</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Coluna da Direita: Card de Reserva (Sticky) -->
            <aside class="reserva-sidebar">
                <div class="reserva-card">
                    <div class="preco-header">
                        <span class="preco-label">Diária a partir de</span>
                        <span class="preco-valor">R$ <?php echo number_format($quarto['valor_diaria'], 2, ',', '.'); ?></span>
                    </div>

                    <form action="checkout.php" method="GET" class="form-reserva">
                        <input type="hidden" name="id_quarto" value="<?php echo $id_quarto; ?>">

                        <div class="form-group-reserva">
                            <label>Check-in</label>
                            <input type="date" name="checkin" required>
                        </div>
                        
                        <div class="form-group-reserva">
                            <label>Check-out</label>
                            <input type="date" name="checkout" required>
                        </div>

                        <div class="form-group-reserva">
                            <label>Tipo de Reserva</label>
                            <select name="tipo_reserva" id="tipo_reserva" onchange="toggleCamas()">
                                <option value="quarto_completo">Quarto Completo</option>
                                <option value="cama_individual">Cama Individual</option>
                            </select>
                        </div>

                        <div class="form-group-reserva" id="select-cama" style="display: none;">
                            <label>Escolha a Cama</label>
                            <select name="id_cama">
                                <?php foreach ($camas as $cama): ?>
                                    <option value="<?php echo $cama['id_cama']; ?>">
                                        <?php echo htmlspecialchars($cama['identificacao']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn-reservar-agora">
                            <i class="fas fa-calendar-check"></i> Reservar Agora
                        </button>
                    </form>

                    <p class="reserva-info-extra">
                        <i class="fas fa-shield-alt"></i> Você só paga ao confirmar a reserva.
                    </p>
                </div>
            </aside>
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
        // Mostra o select de camas apenas se "Cama Individual" for selecionado
        function toggleCamas() {
            const tipo = document.getElementById('tipo_reserva').value;
            const selectCama = document.getElementById('select-cama');
            
            if (tipo === 'cama_individual') {
                selectCama.style.display = 'block';
            } else {
                selectCama.style.display = 'none';
            }
        }
    </script>

</body>
</html>
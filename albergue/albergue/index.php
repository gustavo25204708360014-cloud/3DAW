<?php
include "verificar_login.php";
include "conexao.php";

$sql = "SELECT q.id_quarto, q.identificacao, q.descricao, q.valor_diaria,
        COUNT(c.id_cama) AS quantidade_camas
        FROM quartos q
        LEFT JOIN camas c ON c.id_quarto = q.id_quarto AND c.status = 1
        GROUP BY q.id_quarto";

$resultado = mysqli_query($conexao, $sql);

$quartos = [];
while ($quarto = mysqli_fetch_assoc($resultado)) {
    $quartos[] = $quarto;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Base - Sua casa longe de casa</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Header Transparente sobre o Banner -->
    <header class="header-transparent">
        <a href="index.php" class="logo">
            <div class="logo-icon"></div>
            <span>Hostel Base</span>
        </a>
        <nav class="nav-links">
            <a href="#quartos">Quartos</a>
            <a href="#diferenciais">Sobre</a>
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <a href="perfil.php" class="btn-nav">Meu Perfil</a>
            <?php else: ?>
                <a href="login.php" class="btn-nav-outline">Entrar</a>
                <a href="cadastro.php" class="btn-nav">Cadastrar</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <!-- =========================================
             HERO - BANNER COM IMAGEM DE FUNDO
             ========================================= -->
        <section class="hero">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <span class="hero-tag">Bem-vindo ao Hostel Base</span>
                <h1>Onde o descanso encontra o destino</h1>
                <p>Um espaço acolhedor para quem viaja leve, busca conexão e quer pausar num canto tranquilo.</p>
                
                <!-- Barra de Busca Flutuante -->
                <div class="search-bar">
                    <div class="search-field">
                        <label>Check-in</label>
                        <input type="date">
                    </div>
                    <div class="search-field">
                        <label>Check-out</label>
                        <input type="date">
                    </div>
                    <div class="search-field">
                        <label>Hóspedes</label>
                        <input type="text" placeholder="2 pessoas">
                    </div>
                    <button class="btn-search"><i class="fas fa-search"></i> Buscar</button>
                </div>
            </div>
        </section>

        <!-- =========================================
             QUARTOS - DESTAQUE
             ========================================= -->
        <section class="section-quartos" id="quartos">
            <div class="section-header">
                <div>
                    <span class="section-subtitle">Acomodações</span>
                    <h2>Quartos mais cobiçados</h2>
                </div>
                <a href="quartos.php" class="link-ver-todos">Ver todos <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="quartos-grid">
                <?php if (empty($quartos)): ?>
                    <p class="sem-quartos">Nenhum quarto disponível no momento.</p>
                <?php else: ?>
                    <?php foreach ($quartos as $quarto): ?>
                        <div class="quarto-card">
                            <div class="quarto-img" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=600&auto=format&fit=crop');">
                                <span class="badge-nota"><i class="fas fa-star"></i> 7.2</span>
                            </div>
                            <div class="quarto-body">
                                <h3><?php echo htmlspecialchars($quarto['identificacao']); ?></h3>
                                <p class="quarto-local"><i class="fas fa-map-marker-alt"></i> Centro, São Paulo</p>
                                
                                <div class="quarto-detalhes">
                                    <span><i class="fas fa-bed"></i> <?php echo $quarto['quantidade_camas']; ?> camas</span>
                                    <span><i class="fas fa-wifi"></i> Wi-Fi</span>
                                </div>
                                
                                <div class="quarto-footer">
                                    <div class="preco-box">
                                        <span class="preco-label">a partir de</span>
                                        <span class="preco">R$ <?php echo number_format($quarto['valor_diaria'], 2, ',', '.'); ?></span>
                                    </div>
                                    <a href="detalhes_quarto.php?id=<?php echo $quarto['id_quarto']; ?>" class="btn-reservar">Reservar</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <!-- =========================================
             DIFERENCIAIS
             ========================================= -->
        <section class="section-diferenciais" id="diferenciais">
            <div class="section-header center">
                <span class="section-subtitle">Nossos valores</span>
                <h2>Por que escolher o Hostel Base?</h2>
            </div>
            
            <div class="diferenciais-grid">
                <div class="diferencial-card">
                    <div class="icon-circle"><i class="fas fa-users"></i></div>
                    <h3>Comunidade vibrante</h3>
                    <p>Conheça viajantes do mundo todo e crie memórias inesquecíveis.</p>
                </div>
                <div class="diferencial-card">
                    <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
                    <h3>Localização central</h3>
                    <p>Perto dos principais pontos turísticos e transporte público.</p>
                </div>
                <div class="diferencial-card">
                    <div class="icon-circle"><i class="fas fa-coffee"></i></div>
                    <h3>Café da manhã incluso</h3>
                    <p>Comece o dia com energia e um café fresquinho por conta da casa.</p>
                </div>
                <div class="diferencial-card">
                    <div class="icon-circle"><i class="fas fa-wifi"></i></div>
                    <h3>Wi-Fi super rápido</h3>
                    <p>Fique conectado com internet de alta velocidade em todas as áreas.</p>
                </div>
            </div>
        </section>

        <!-- =========================================
             CALL TO ACTION FINAL
             ========================================= -->
        <section class="cta-final">
            <h2>Pronto para sua próxima aventura?</h2>
            <p>Reserve agora e garanta o melhor preço para sua estadia.</p>
            <a href="cadastro.php" class="btn-cta">Criar conta grátis</a>
        </section>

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
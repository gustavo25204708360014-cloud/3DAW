<?php
include "verificar_login.php";
include "conexao.php";

// --- SUA QUERY ORIGINAL ---
$sql = "SELECT q.id_quarto, q.identificacao, q.descricao, q.valor_diaria,
        COUNT(c.id_cama) AS quantidade_camas
        FROM quartos q
        LEFT JOIN camas c ON c.id_quarto = q.id_quarto AND c.status = 1
        GROUP BY q.id_quarto
        ORDER BY q.identificacao";

$resultado = mysqli_query($conexao, $sql);

// Guarda os dados em array para usar no HTML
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
    <title>Todos os Quartos - Hostel Base</title>
    <link rel="stylesheet" href="css/quartos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Header Sólido (não transparente, pois não há banner) -->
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

    <main>
        <!-- =========================================
             CABEÇALHO DA PÁGINA
             ========================================= -->
        <section class="page-hero">
            <div class="page-hero-content">
                <span class="section-subtitle">Nossas Acomodações</span>
                <h1>Encontre o quarto perfeito para você</h1>
                <p>Todos os nossos quartos são pensados para oferecer conforto, praticidade e a melhor experiência durante sua estadia.</p>
            </div>
        </section>

        <!-- =========================================
             BARRA DE FILTROS (VISUAL)
             ========================================= -->
        <section class="filtros-section">
            <div class="filtros-container">
                <div class="filtro-grupo">
                    <label><i class="fas fa-sort-amount-down"></i> Ordenar por:</label>
                    <select>
                        <option>Nome (A-Z)</option>
                        <option>Menor Preço</option>
                        <option>Maior Preço</option>
                    </select>
                </div>
                <div class="filtro-grupo">
                    <label><i class="fas fa-bed"></i> Camas:</label>
                    <select>
                        <option>Todas</option>
                        <option>1 cama</option>
                        <option>2 camas</option>
                        <option>3 ou mais</option>
                    </select>
                </div>
                <div class="filtro-grupo">
                    <label><i class="fas fa-dollar-sign"></i> Faixa de Preço:</label>
                    <select>
                        <option>Qualquer valor</option>
                        <option>Até R$ 150</option>
                        <option>R$ 150 - R$ 300</option>
                        <option>Acima de R$ 300</option>
                    </select>
                </div>
            </div>
        </section>

        <!-- =========================================
             LISTAGEM DE QUARTOS (DADOS DO BANCO)
             ========================================= -->
        <section class="quartos-listagem">
            <div class="section-header">
                <h2><?php echo count($quartos); ?> acomodações disponíveis</h2>
            </div>

            <div class="quartos-grid">
                <?php if (empty($quartos)): ?>
                    <div class="empty-state">
                        <i class="fas fa-bed"></i>
                        <h3>Nenhum quarto disponível</h3>
                        <p>No momento não temos quartos cadastrados. Volte em breve!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($quartos as $quarto): ?>
                        <div class="quarto-card">
                            <div class="quarto-img" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=600&auto=format&fit=crop');">
                                <span class="badge-nota"><i class="fas fa-star"></i> 7.2</span>
                                <span class="badge-camas">
                                    <i class="fas fa-bed"></i> <?php echo $quarto['quantidade_camas']; ?>
                                </span>
                            </div>
                            <div class="quarto-body">
                                <h3>Quarto <?php echo htmlspecialchars($quarto['identificacao']); ?></h3>
                                <p class="quarto-desc"><?php echo htmlspecialchars($quarto['descricao']); ?></p>
                                
                                <div class="quarto-detalhes">
                                    <span><i class="fas fa-wifi"></i> Wi-Fi grátis</span>
                                    <span><i class="fas fa-coffee"></i> Café incluso</span>
                                    <span><i class="fas fa-snowflake"></i> Ar-condicionado</span>
                                </div>
                                
                                <div class="quarto-footer">
                                    <div class="preco-box">
                                        <span class="preco-label">Diária a partir de</span>
                                        <span class="preco">R$ <?php echo number_format($quarto['valor_diaria'], 2, ',', '.'); ?></span>
                                    </div>
                                    <a href="detalhes_quarto.php?id=<?php echo $quarto['id_quarto']; ?>" class="btn-detalhes">
                                        Ver detalhes <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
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
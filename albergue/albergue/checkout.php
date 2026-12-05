
<?php
session_start();
include "conexao.php";

$mensagem = "";
$tipo_mensagem = "";
$reserva_concluida = false;
$id_reserva_criada = null;

$id_quarto = 0;
$tipo_reserva = "quarto_completo";
$id_cama_selecionada = 0;

$checkin_get = "";
$checkout_get = "";

$camas_disponiveis = [];
$camas_marcadas = [];

$quarto = null;
$datas_validas = false;

// Recebe os dados da URL
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['id_quarto'])) {
        $id_quarto = (int) $_GET['id_quarto'];
    }

    if (isset($_GET['tipo_reserva'])) {
        $tipo_reserva = $_GET['tipo_reserva'];
    }

    if (isset($_GET['id_cama'])) {
        $id_cama_selecionada = (int) $_GET['id_cama'];
    }

    if (isset($_GET['checkin'])) {
        $checkin_get = $_GET['checkin'];
    }

    if (isset($_GET['checkout'])) {
        $checkout_get = $_GET['checkout'];
    }
}

// Recebe os dados enviados pelo formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_quarto = (int) $_POST['id_quarto'];

    if (isset($_POST['data_entrada'])) {
        $checkin_get = $_POST['data_entrada'];
    }

    if (isset($_POST['data_saida'])) {
        $checkout_get = $_POST['data_saida'];
    }

    if (isset($_POST['camas'])) {
        $camas_marcadas = $_POST['camas'];
    }
}

// Busca o quarto
if ($id_quarto > 0) {
    $sql_quarto = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
    $resultado_quarto = mysqli_query($conexao, $sql_quarto);

    if ($resultado_quarto) {
        $quarto = mysqli_fetch_assoc($resultado_quarto);
    }
}

// Verifica se as datas foram preenchidas corretamente
if ($checkin_get != "" && $checkout_get != "") {
    $entrada = strtotime($checkin_get);
    $saida = strtotime($checkout_get);

    if ($entrada !== false && $saida !== false && $saida > $entrada) {
        $datas_validas = true;
    } else {
        $mensagem = "Informe um período válido. A saída deve ser posterior à entrada.";
        $tipo_mensagem = "erro";
    }
}

// Busca somente as camas disponíveis no período
if ($datas_validas && $quarto) {

    $sql_camas = "SELECT *
                  FROM camas c
                  WHERE c.id_quarto = $id_quarto
                  AND c.status = 1
                  AND c.id_cama NOT IN (
                      SELECT rc.id_cama
                      FROM reserva_camas rc
                      INNER JOIN reservas r
                      ON r.id_reserva = rc.id_reserva
                      WHERE r.status != 'cancelada'
                      AND r.data_entrada < '$checkout_get'
                      AND r.data_saida > '$checkin_get'
                  )
                  ORDER BY c.identificacao";

    $resultado_camas = mysqli_query($conexao, $sql_camas);

    if ($resultado_camas) {
        while ($cama = mysqli_fetch_assoc($resultado_camas)) {
            $camas_disponiveis[] = $cama;
        }
    }
}

// PROCESSAMENTO DA RESERVA
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!isset($_SESSION['id_usuario'])) {
        $mensagem = "Faça login para realizar uma reserva.";
        $tipo_mensagem = "erro";

    } else if (!$quarto) {
        $mensagem = "Quarto não encontrado.";
        $tipo_mensagem = "erro";

    } else if (!$datas_validas) {
        $mensagem = "Informe datas válidas para realizar a reserva.";
        $tipo_mensagem = "erro";

    } else if (empty($camas_marcadas)) {
        $mensagem = "Selecione pelo menos uma cama.";
        $tipo_mensagem = "erro";

    } else {

        $diarias = (strtotime($checkin_get) - strtotime($checkout_get)) / 86400;
        $diarias = abs($diarias);

        $valor_total = 0;
        $camas_selecionadas = [];
        $erro_conflito = false;

        foreach ($camas_marcadas as $id_cama) {

            $id_cama = (int) $id_cama;

            // Verifica se a cama pertence ao quarto e está ativa
            $sql_cama = "SELECT c.id_cama, c.identificacao, q.valor_diaria
                         FROM camas c
                         INNER JOIN quartos q
                         ON q.id_quarto = c.id_quarto
                         WHERE c.id_cama = $id_cama
                         AND c.id_quarto = $id_quarto
                         AND c.status = 1";

            $resultado_cama = mysqli_query($conexao, $sql_cama);
            $cama = mysqli_fetch_assoc($resultado_cama);

            if (!$cama) {
                $mensagem = "Uma das camas não foi encontrada ou está desativada.";
                $tipo_mensagem = "erro";
                $erro_conflito = true;
                break;
            }

            // Verifica se a cama já está reservada no período
            $sql_verifica = "SELECT *
                             FROM reserva_camas rc
                             INNER JOIN reservas r
                             ON r.id_reserva = rc.id_reserva
                             WHERE rc.id_cama = $id_cama
                             AND r.status != 'cancelada'
                             AND r.data_entrada < '$checkout_get'
                             AND r.data_saida > '$checkin_get'";

            $resultado_verifica = mysqli_query($conexao, $sql_verifica);

            if (mysqli_num_rows($resultado_verifica) > 0) {
                $mensagem = "Uma das camas já foi reservada nesse período. Escolha novamente.";
                $tipo_mensagem = "erro";
                $erro_conflito = true;
                break;
            }

            // Calcula o valor da cama
            $valor_cama = $cama['valor_diaria'] * $diarias;

            $valor_total += $valor_cama;

            $camas_selecionadas[] = [
                'id_cama' => $id_cama,
                'valor_diaria' => $cama['valor_diaria']
            ];
        }

        // Se todas as camas estiverem disponíveis, cria a reserva
        if (!$erro_conflito) {

            $id_usuario = (int) $_SESSION['id_usuario'];

            $sql_reserva = "INSERT INTO reservas
                            (id_usuario, data_entrada, data_saida, valor_total, status, data_reserva)
                            VALUES
                            ($id_usuario, '$checkin_get', '$checkout_get', $valor_total, 'pendente', NOW())";

            if (mysqli_query($conexao, $sql_reserva)) {

                $id_reserva = mysqli_insert_id($conexao);

                // Vincula as camas à reserva
                foreach ($camas_selecionadas as $cama) {

                    $id_cama = $cama['id_cama'];
                    $valor_diaria = $cama['valor_diaria'];

                    $sql_vinculo = "INSERT INTO reserva_camas
                                    (id_reserva, id_cama, valor_diaria)
                                    VALUES
                                    ($id_reserva, $id_cama, $valor_diaria)";

                    mysqli_query($conexao, $sql_vinculo);
                }

                $mensagem = "Reserva realizada com sucesso!";
                $tipo_mensagem = "sucesso";

                $reserva_concluida = true;
                $id_reserva_criada = $id_reserva;

            } else {
                $mensagem = "Erro ao realizar a reserva.";
                $tipo_mensagem = "erro";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Finalizar Reserva - Hostel Base</title>

    <link rel="stylesheet" href="css/checkout.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <header class="header-solid">

        <a href="index.php" class="logo">
            <div class="logo-icon"></div>
            <span>Hostel Base</span>
        </a>

        <nav class="nav-links">
            <a href="index.php">Início</a>
            <a href="quartos.php">Quartos</a>

            <?php if (isset($_SESSION['id_usuario'])): ?>
                <a href="perfil.php" class="btn-nav">Meu Perfil</a>
            <?php endif; ?>
        </nav>

    </header>

    <main class="checkout-container">

        <?php if (!empty($mensagem)): ?>

            <div class="alert alert-<?php echo $tipo_mensagem; ?>">
                <i class="fas <?php echo $tipo_mensagem == 'sucesso' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>

                <?php echo htmlspecialchars($mensagem); ?>
            </div>

        <?php endif; ?>


        <?php if ($reserva_concluida): ?>

            <div class="sucesso-card">

                <div class="sucesso-icon">
                    <i class="fas fa-check"></i>
                </div>

                <h1>Reserva Confirmada!</h1>

                <p>Sua reserva foi registrada com sucesso. O código dela é:</p>

                <div class="codigo-reserva">
                    #<?php echo $id_reserva_criada; ?>
                </div>

                <p class="sucesso-info">
                    Você pode acompanhar o status na página "Minhas Reservas".
                </p>

                <div class="sucesso-acoes">
                    <a href="minhas_reservas.php" class="btn-primary">
                        Ver Minhas Reservas
                    </a>

                    <a href="index.php" class="btn-outline">
                        Voltar ao Início
                    </a>
                </div>

            </div>

        <?php else: ?>

            <div class="checkout-header">

                <span class="section-subtitle">Checkout</span>

                <h1>Finalize sua reserva</h1>

                <p>Escolha o período da sua estadia e veja as camas disponíveis.</p>

            </div>


            <div class="checkout-grid">

                <div class="checkout-form-area">

                    <!-- FORMULÁRIO DE PESQUISA DAS DATAS -->
                    <div class="form-card">

                        <h3>
                            <i class="fas fa-calendar-alt"></i>
                            Período da Estadia
                        </h3>

                        <form action="checkout.php" method="GET">

                            <input type="hidden" name="id_quarto" value="<?php echo $id_quarto; ?>">

                            <input type="hidden" name="tipo_reserva" value="<?php echo htmlspecialchars($tipo_reserva); ?>">

                            <input type="hidden" name="id_cama" value="<?php echo $id_cama_selecionada; ?>">

                            <div class="form-row">

                                <div class="form-group">

                                    <label>Data de Entrada</label>

                                    <input
                                        type="date"
                                        name="checkin"
                                        value="<?php echo htmlspecialchars($checkin_get); ?>"
                                        required
                                        onchange="verificarDatas()"
                                    >

                                </div>

                                <div class="form-group">

                                    <label>Data de Saída</label>

                                    <input
                                        type="date"
                                        name="checkout"
                                        value="<?php echo htmlspecialchars($checkout_get); ?>"
                                        required
                                        onchange="verificarDatas()"
                                    >

                                </div>

                            </div>

                            <button type="submit" class="btn-confirmar">
                                <i class="fas fa-search"></i>
                                Verificar Disponibilidade
                            </button>

                        </form>

                    </div>


                    <!-- FORMULÁRIO DE RESERVA -->
                    <form action="checkout.php" method="POST" class="form-reserva">

                        <input type="hidden" name="id_quarto" value="<?php echo $id_quarto; ?>">

                        <input type="hidden" name="data_entrada" value="<?php echo htmlspecialchars($checkin_get); ?>">

                        <input type="hidden" name="data_saida" value="<?php echo htmlspecialchars($checkout_get); ?>">


                        <div class="form-card">

                            <h3>
                                <i class="fas fa-bed"></i>
                                Camas Disponíveis
                            </h3>


                            <?php if (!$quarto): ?>

                                <p class="sem-camas-msg">
                                    Quarto não encontrado.
                                </p>

                            <?php else: ?>

                                <?php if (!$datas_validas): ?>

                                    <p class="sem-camas-msg">
                                        Selecione as datas de entrada e saída para visualizar as camas disponíveis.
                                    </p>

                                <?php else: ?>

                                    <?php if (empty($camas_disponiveis)): ?>

                                        <p class="sem-camas-msg">
                                            Não existem camas disponíveis para esse período.
                                        </p>

                                    <?php else: ?>

                                        <div class="camas-checkbox-grid">

                                            <?php foreach ($camas_disponiveis as $cama): ?>

                                                <label class="cama-checkbox-label">

                                                    <input
                                                        type="checkbox"
                                                        name="camas[]"
                                                        value="<?php echo $cama['id_cama']; ?>"
                                                        <?php
                                                        if (in_array($cama['id_cama'], $camas_marcadas)) {
                                                            echo 'checked';
                                                        } else if ($id_cama_selecionada == $cama['id_cama']) {
                                                            echo 'checked';
                                                        } else if ($tipo_reserva == 'quarto_completo') {
                                                            echo 'checked';
                                                        }
                                                        ?>
                                                    >

                                                    <div class="cama-checkbox-card">

                                                        <i class="fas fa-bed"></i>

                                                        <span>
                                                            <?php echo htmlspecialchars($cama['identificacao']); ?>
                                                        </span>

                                                        <i class="fas fa-check-circle check-icon"></i>

                                                    </div>

                                                </label>

                                            <?php endforeach; ?>

                                        </div>

                                        <p class="form-hint">
                                            <i class="fas fa-info-circle"></i>
                                            Selecione uma ou mais camas para reservar.
                                        </p>

                                    <?php endif; ?>

                                <?php endif; ?>

                            <?php endif; ?>

                        </div>


                        <?php if ($datas_validas && !empty($camas_disponiveis)): ?>

                            <button type="submit" class="btn-confirmar">

                                <i class="fas fa-lock"></i>
                                Confirmar Reserva

                            </button>

                        <?php endif; ?>

                    </form>

                </div>


                <!-- RESUMO DA RESERVA -->
                <aside class="checkout-resumo">

                    <div class="resumo-card">

                        <h3>Resumo da Reserva</h3>

                        <?php if ($quarto): ?>

                            <div class="resumo-quarto">

                                <div class="resumo-img" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=400&auto=format&fit=crop');"></div>

                                <div class="resumo-info">

                                    <h4>
                                        <?php echo htmlspecialchars($quarto['identificacao']); ?>
                                    </h4>

                                    <p>
                                        <?php echo htmlspecialchars($quarto['descricao']); ?>
                                    </p>

                                </div>

                            </div>


                            <div class="resumo-itens">

                                <div class="resumo-item">

                                    <span>Diária</span>

                                    <span>
                                        R$ <?php echo number_format($quarto['valor_diaria'], 2, ',', '.'); ?>
                                    </span>

                                </div>

                                <div class="resumo-item">

                                    <span>Tipo</span>

                                    <span>
                                        <?php echo $tipo_reserva == 'quarto_completo' ? 'Quarto Completo' : 'Cama Individual'; ?>
                                    </span>

                                </div>

                                <?php if ($datas_validas): ?>

                                    <div class="resumo-item">

                                        <span>Entrada</span>

                                        <span>
                                            <?php echo date('d/m/Y', strtotime($checkin_get)); ?>
                                        </span>

                                    </div>

                                    <div class="resumo-item">

                                        <span>Saída</span>

                                        <span>
                                            <?php echo date('d/m/Y', strtotime($checkout_get)); ?>
                                        </span>

                                    </div>

                                <?php endif; ?>

                            </div>

                        <?php else: ?>

                            <p class="sem-dados">
                                Quarto não encontrado.
                            </p>

                        <?php endif; ?>


                        <div class="resumo-total">

                            <span>Total estimado</span>

                            <span class="valor-total">
                                Calculado após a seleção das camas
                            </span>

                        </div>

                        <p class="resumo-info-extra">

                            <i class="fas fa-shield-alt"></i>

                            Você só paga ao confirmar a reserva.

                        </p>

                    </div>

                </aside>

            </div>

        <?php endif; ?>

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

        function verificarDatas() {

            var entrada = document.querySelector('input[name="checkin"]');
            var saida = document.querySelector('input[name="checkout"]');

            if (entrada.value != "" && saida.value != "") {

                if (saida.value > entrada.value) {
                    entrada.form.submit();
                }

            }

        }

    </script>

</body>

</html>


<?php
include "../verificar_admin.php";
include "../conexao.php";

$mensagem = "";
$tipo_mensagem = "";

$identificacao = "";
$andar = "";
$descricao = "";
$valor_diaria = "";
$quantidade_camas = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $identificacao = $_POST['identificacao'];
    $andar = (int) $_POST['andar'];
    $descricao = $_POST['descricao'];
    $valor_diaria = (float) $_POST['valor_diaria'];
    $quantidade_camas = (int) $_POST['quantidade_camas'];

    if ($identificacao == "" || $quantidade_camas <= 0 || $valor_diaria < 0) {

        $mensagem = "Preencha os campos corretamente.";
        $tipo_mensagem = "erro";

    } else {

        $sql = "INSERT INTO quartos
                (identificacao, andar, descricao, valor_diaria)
                VALUES
                ('$identificacao', $andar, '$descricao', $valor_diaria)";

        if (mysqli_query($conexao, $sql)) {

            $id_quarto = mysqli_insert_id($conexao);

            // Cadastra as camas automaticamente
            for ($i = 1; $i <= $quantidade_camas; $i++) {

                $identificacao_cama = "Cama " . $i;

                $sql_cama = "INSERT INTO camas
                             (id_quarto, identificacao, status)
                             VALUES
                             ($id_quarto, '$identificacao_cama', 1)";

                mysqli_query($conexao, $sql_cama);
            }

            header("Location: quartos.php");
            exit;

        } else {

            $mensagem = "Erro ao cadastrar o quarto.";
            $tipo_mensagem = "erro";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Adicionar Quarto - Admin</title>

    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/amin_quarttos.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- SIDEBAR -->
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

                <div class="admin-avatar">
                    <i class="fas fa-user-shield"></i>
                </div>

                <div>
                    <span class="admin-nome">
                        <?php echo htmlspecialchars($_SESSION['nome']); ?>
                    </span>

                    <span class="admin-role">Administrador</span>
                </div>

            </div>

            <a href="../logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>

        </div>

    </aside>


    <!-- CONTEÚDO PRINCIPAL -->
    <main class="admin-content">

        <div class="admin-header">

            <div>
                <h1>Adicionar Quarto</h1>
                <p>Cadastre um novo quarto e configure suas camas.</p>
            </div>

            <a href="quartos.php" class="btn-voltar">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>

        </div>


        <!-- MENSAGEM -->
        <?php if (!empty($mensagem)): ?>

            <div class="alert alert-<?php echo $tipo_mensagem; ?>">

                <i class="fas <?php echo $tipo_mensagem == 'sucesso' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>

                <?php echo htmlspecialchars($mensagem); ?>

            </div>

        <?php endif; ?>


        <form action="add_quarto.php" method="POST">

            <!-- DADOS DO QUARTO -->
            <div class="admin-section">

                <div class="section-header-admin">
                    <h2>
                        <i class="fas fa-door-open"></i>
                        Informações do Quarto
                    </h2>
                </div>


                <div class="add-quarto-grid">

                    <div class="form-group">

                        <label>Identificação do Quarto *</label>

                        <input
                            type="text"
                            name="identificacao"
                            placeholder="Ex: Quarto 101"
                            value="<?php echo htmlspecialchars($identificacao); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Andar *</label>

                        <input
                            type="number"
                            name="andar"
                            min="0"
                            placeholder="Ex: 1"
                            value="<?php echo htmlspecialchars($andar); ?>"
                            required
                        >

                    </div>


                    <div class="form-group campo-completo">

                        <label>Descrição</label>

                        <textarea
                            name="descricao"
                            rows="4"
                            placeholder="Descreva as características do quarto..."
                        ><?php echo htmlspecialchars($descricao); ?></textarea>

                    </div>


                    <div class="form-group">

                        <label>Valor da Diária (R$) *</label>

                        <div class="input-com-icone">
                            <span>R$</span>

                            <input
                                type="number"
                                name="valor_diaria"
                                min="0"
                                step="0.01"
                                placeholder="150.00"
                                value="<?php echo htmlspecialchars($valor_diaria); ?>"
                                required
                            >
                        </div>

                    </div>

                </div>

            </div>


            <!-- CONFIGURAÇÃO DAS CAMAS -->
            <div class="admin-section">

                <div class="section-header-admin">
                    <h2>
                        <i class="fas fa-bed"></i>
                        Configuração das Camas
                    </h2>
                </div>

                <div class="config-camas">

                    <div class="config-camas-icon">
                        <i class="fas fa-bed"></i>
                    </div>

                    <div class="config-camas-texto">

                        <h3>Quantidade de Camas</h3>

                        <p>
                            Informe quantas camas este quarto terá.
                            Elas serão cadastradas automaticamente como disponíveis.
                        </p>

                    </div>

                </div>


                <div class="form-group quantidade-camas">

                    <label>Quantidade de camas *</label>

                    <input
                        type="number"
                        name="quantidade_camas"
                        id="quantidade_camas"
                        min="1"
                        max="100"
                        placeholder="Ex: 4"
                        value="<?php echo htmlspecialchars($quantidade_camas); ?>"
                        required
                    >

                </div>


                <!-- PRÉVIA DAS CAMAS -->
                <div class="previa-camas" id="previa-camas">

                    <div class="previa-camas-header">

                        <h3>
                            <i class="fas fa-list"></i>
                            Prévia das Camas
                        </h3>

                        <span id="contador-camas">0 camas</span>

                    </div>

                    <div class="previa-camas-grid" id="lista-camas">

                        <p class="previa-vazia">
                            Informe a quantidade de camas para visualizar a prévia.
                        </p>

                    </div>

                </div>

            </div>


            <!-- BOTÕES -->
            <div class="add-quarto-acoes">

                <a href="quartos.php" class="btn-cancelar">
                    Cancelar
                </a>

                <button type="submit" class="btn-salvar">
                    <i class="fas fa-save"></i>
                    Cadastrar Quarto
                </button>

            </div>

        </form>

    </main>


    <script>

        const campoQuantidade = document.getElementById('quantidade_camas');
        const listaCamas = document.getElementById('lista-camas');
        const contadorCamas = document.getElementById('contador-camas');

        function atualizarPrevia() {

            let quantidade = parseInt(campoQuantidade.value);

            listaCamas.innerHTML = "";

            if (isNaN(quantidade) || quantidade <= 0 || quantidade > 100) {

                contadorCamas.textContent = "0 camas";

                listaCamas.innerHTML = `
                    <p class="previa-vazia">
                        Informe uma quantidade entre 1 e 100.
                    </p>
                `;

                return;
            }

            contadorCamas.textContent = quantidade + (quantidade == 1 ? " cama" : " camas");

            for (let i = 1; i <= quantidade; i++) {

                let cama = document.createElement('div');

                cama.className = 'previa-cama-item';

                cama.innerHTML = `
                    <i class="fas fa-bed"></i>
                    <span>Cama ${i}</span>
                    <span class="status-disponivel">Disponível</span>
                `;

                listaCamas.appendChild(cama);
            }
        }

        campoQuantidade.addEventListener('input', atualizarPrevia);

        atualizarPrevia();

    </script>

</body>
</html>

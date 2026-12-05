
<?php
include "../verificar_admin.php";
include "../conexao.php";

$mensagem = "";

// Verifica se o ID foi informado
if (!isset($_GET['id'])) {
    header("Location: quartos.php");
    exit;
}

$id_quarto = (int) $_GET['id'];

// Busca os dados do quarto
$sql_quarto = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
$resultado_quarto = mysqli_query($conexao, $sql_quarto);

if (mysqli_num_rows($resultado_quarto) == 0) {
    header("Location: quartos.php");
    exit;
}

$quarto = mysqli_fetch_assoc($resultado_quarto);

// Processamento do formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if ($_POST['acao'] == 'atualizar') {

        $identificacao = $_POST['identificacao'];
        $andar = (int) $_POST['andar'];
        $descricao = $_POST['descricao'];
        $valor_diaria = (float) $_POST['valor_diaria'];
        $quantidade_adicionar = (int) $_POST['quantidade_adicionar'];

        if (
            empty($identificacao) ||
            $valor_diaria < 0 ||
            $quantidade_adicionar < 0 ||
            $quantidade_adicionar > 100
        ) {
            $mensagem = "Preencha os campos corretamente.";
        } else {

            // Atualiza os dados do quarto
            $sql = "UPDATE quartos SET
                    identificacao = '$identificacao',
                    andar = $andar,
                    descricao = '$descricao',
                    valor_diaria = $valor_diaria
                    WHERE id_quarto = $id_quarto";

            mysqli_query($conexao, $sql);

            // Atualiza o status das camas existentes
            if (isset($_POST['status_cama'])) {

                foreach ($_POST['status_cama'] as $id_cama => $status) {

                    $id_cama = (int) $id_cama;

                    if ($status == 'ATIVA' || $status == 'INATIVA') {

                        $sql_cama = "UPDATE camas
                                     SET status = '$status'
                                     WHERE id_cama = $id_cama
                                     AND id_quarto = $id_quarto";

                        mysqli_query($conexao, $sql_cama);
                    }
                }
            }

            // Adiciona novas camas
            if ($quantidade_adicionar > 0) {

                $sql_total = "SELECT COUNT(*) AS total
                              FROM camas
                              WHERE id_quarto = $id_quarto";

                $resultado_total = mysqli_query($conexao, $sql_total);
                $dados_total = mysqli_fetch_assoc($resultado_total);

                $numero_cama = $dados_total['total'] + 1;

                for ($i = 0; $i < $quantidade_adicionar; $i++) {

                    $nome_cama = "Cama " . $numero_cama;

                    $sql_nova_cama = "INSERT INTO camas
                                      (id_quarto, identificacao, status)
                                      VALUES
                                      ($id_quarto, '$nome_cama', 'ATIVA')";

                    mysqli_query($conexao, $sql_nova_cama);

                    $numero_cama++;
                }
            }

            header("Location: quartos.php");
            exit;
        }

        // Mantém os valores digitados caso haja erro
        $quarto['identificacao'] = $identificacao;
        $quarto['andar'] = $andar;
        $quarto['descricao'] = $descricao;
        $quarto['valor_diaria'] = $valor_diaria;
    }
}

// Busca as camas do quarto
$sql_camas = "SELECT * FROM camas
              WHERE id_quarto = $id_quarto
              ORDER BY id_cama";

$resultado_camas = mysqli_query($conexao, $sql_camas);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Quarto</title>

    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/amin_quarttos.css">
</head>
<body>

<div class="admin-container">

    <aside class="sidebar">

        <h2>Albergue</h2>

        <nav>
            <a href="index.php">Dashboard</a>
            <a href="quartos.php" class="ativo">Quartos</a>
            <a href="reservas.php">Reservas</a>
            <a href="usuarios.php">Usuários</a>
        </nav>

    </aside>

    <main class="admin-content">

        <header class="admin-header">

            <div>
                <h1>Editar quarto</h1>
                <p>Altere as informações e gerencie as camas deste quarto.</p>
            </div>

            <a href="quartos.php" class="btn-voltar">Voltar</a>

        </header>

        <?php if ($mensagem != "") { ?>

            <div class="alert alert-erro">
                <?php echo $mensagem; ?>
            </div>

        <?php } ?>

        <section class="admin-section">

            <form method="POST">

                <input type="hidden" name="acao" value="atualizar">

                <h2>Informações do quarto</h2>

                <div class="add-quarto-grid">

                    <div class="form-group">

                        <label>Identificação do quarto</label>

                        <input
                            type="text"
                            name="identificacao"
                            value="<?php echo htmlspecialchars($quarto['identificacao']); ?>"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Andar</label>

                        <input
                            type="number"
                            name="andar"
                            value="<?php echo $quarto['andar']; ?>"
                            required
                        >

                    </div>

                    <div class="form-group campo-completo">

                        <label>Descrição</label>

                        <textarea name="descricao" rows="3"><?php echo htmlspecialchars($quarto['descricao']); ?></textarea>

                    </div>

                    <div class="form-group">

                        <label>Valor da diária (R$)</label>

                        <input
                            type="number"
                            name="valor_diaria"
                            step="0.01"
                            min="0"
                            value="<?php echo $quarto['valor_diaria']; ?>"
                            required
                        >

                    </div>

                </div>

                <hr>

                <h2>Gerenciar camas</h2>

                <p>Altere a disponibilidade das camas ou adicione novas ao quarto.</p>

                <div class="camas-edicao-grid">

                    <?php while ($cama = mysqli_fetch_assoc($resultado_camas)) { ?>

                        <div class="cama-edicao-item">

                            <div>

                                <strong>
                                    <?php echo htmlspecialchars($cama['identificacao']); ?>
                                </strong>

                                <span class="<?php echo $cama['status'] == 'ATIVA' ? 'status-disponivel' : 'status-indisponivel'; ?>">

                                    <?php
                                    echo $cama['status'] == 'ATIVA'
                                        ? 'Disponível'
                                        : 'Indisponível';
                                    ?>

                                </span>

                            </div>

                            <select name="status_cama[<?php echo $cama['id_cama']; ?>]">

                                <option
                                    value="ATIVA"
                                    <?php echo $cama['status'] == 'ATIVA' ? 'selected' : ''; ?>
                                >
                                    Disponível
                                </option>

                                <option
                                    value="INATIVA"
                                    <?php echo $cama['status'] == 'INATIVA' ? 'selected' : ''; ?>
                                >
                                    Indisponível
                                </option>

                            </select>

                        </div>

                    <?php } ?>

                </div>

                <div class="form-group adicionar-camas">

                    <label>Adicionar novas camas</label>

                    <input
                        type="number"
                        name="quantidade_adicionar"
                        value="0"
                        min="0"
                        max="100"
                    >

                    <small>
                        As novas camas serão cadastradas como disponíveis.
                    </small>

                </div>

                <div class="form-actions">

                    <a href="quartos.php" class="btn-cancelar">
                        Cancelar
                    </a>

                    <button type="submit" class="btn-salvar">
                        Salvar alterações
                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>

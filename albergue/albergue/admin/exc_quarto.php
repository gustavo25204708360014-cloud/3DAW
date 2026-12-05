
<?php
include("../verificar_admin.php");
include("../conexao.php");

if (isset($_GET['id'])) {
    $id_quarto = $_GET['id'];

    // Busca o quarto
    $sql_quarto = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
    $resultado_quarto = mysqli_query($conexao, $sql_quarto);

    if (mysqli_num_rows($resultado_quarto) == 0) {
        header("Location: quartos.php");
        exit;
    }

    $quarto = mysqli_fetch_assoc($resultado_quarto);

    // Verifica se alguma cama possui reserva
    $sql_verificar = "SELECT camas.id_cama
                      FROM camas
                      INNER JOIN reserva_camas
                      ON camas.id_cama = reserva_camas.id_cama
                      WHERE camas.id_quarto = $id_quarto";

    $resultado_verificar = mysqli_query($conexao, $sql_verificar);

    if (mysqli_num_rows($resultado_verificar) > 0) {
        $erro = "Não é possível excluir este quarto, pois existem camas vinculadas a reservas.";
    } else {
        $erro = "";
    }

} else {
    header("Location: quartos.php");
    exit;
}

// Confirma a exclusão
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirmar'])) {

    // Verifica novamente se existem reservas vinculadas
    $sql_verificar = "SELECT camas.id_cama
                      FROM camas
                      INNER JOIN reserva_camas
                      ON camas.id_cama = reserva_camas.id_cama
                      WHERE camas.id_quarto = $id_quarto";

    $resultado_verificar = mysqli_query($conexao, $sql_verificar);

    if (mysqli_num_rows($resultado_verificar) > 0) {
        $erro = "Não é possível excluir este quarto, pois existem camas vinculadas a reservas.";
    } else {

        // Exclui as características do quarto
        $sql_caracteristicas = "DELETE FROM caracteristicas_quarto
                                WHERE id_quarto = $id_quarto";
        mysqli_query($conexao, $sql_caracteristicas);

        // Exclui as camas do quarto
        $sql_camas = "DELETE FROM camas
                      WHERE id_quarto = $id_quarto";
        mysqli_query($conexao, $sql_camas);

        // Exclui o quarto
        $sql_excluir = "DELETE FROM quartos
                        WHERE id_quarto = $id_quarto";

        if (mysqli_query($conexao, $sql_excluir)) {
            header("Location: quartos.php");
            exit;
        } else {
            $erro = "Erro ao excluir o quarto.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Quarto</title>

    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/amin_quarttos.css">
</head>
<body>

<div class="admin-container">


    <main class="admin-main">

        <header class="admin-header">
            <div>
                <h1>Excluir quarto</h1>
                <p>Confirme a exclusão do quarto selecionado.</p>
            </div>
        </header>

        <section class="admin-section">

            <?php if ($erro != "") { ?>

                <div class="alert alert-erro">
                    <?php echo $erro; ?>
                </div>

                <div class="form-actions">
                    <a href="quartos.php" class="btn-cancelar">Voltar</a>
                </div>

            <?php } else { ?>

                <div class="confirmacao-exclusao">

                    <div class="icone-exclusao">
                        <i class="fas fa-trash-alt"></i>
                    </div>

                    <h2>Tem certeza que deseja excluir?</h2>

                    <p>
                        Você está prestes a excluir o quarto
                        <strong><?php echo htmlspecialchars($quarto['identificacao']); ?></strong>.
                    </p>

                    <p class="aviso-exclusao">
                        Essa ação também excluirá as camas e as características
                        cadastradas para este quarto. Essa operação não poderá ser desfeita.
                    </p>

                    <form method="POST" class="form-actions">
                        <a href="quartos.php" class="btn-cancelar">Cancelar</a>

                        <button type="submit" name="confirmar" class="btn-excluir">
                            Excluir quarto
                        </button>
                    </form>

                </div>

            <?php } ?>

        </section>

    </main>

</div>

</body>
</html>

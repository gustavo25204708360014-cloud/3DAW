
<?php
include "../include/conexao.php";

$id = intval($_POST['id_quarto']);

// Verifica se existem camas no quarto
$sql = "SELECT * FROM camas WHERE id_quarto = $id";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    echo json_encode("Não é possível excluir! Remova as camas deste quarto primeiro.");
    exit;
}

// Exclui o quarto
$sql = "DELETE FROM quartos WHERE id_quarto = $id";

if (mysqli_query($conexao, $sql) && mysqli_affected_rows($conexao) > 0) {
    echo json_encode("Quarto excluído com sucesso!");
} else {
    echo json_encode("Erro ao excluir quarto!");
}
?>

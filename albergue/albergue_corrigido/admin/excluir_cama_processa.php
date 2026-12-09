
<?php
include "../include/conexao.php";

$id = intval($_POST['id_cama']);

// Verifica se a cama está vinculada a alguma reserva
$sql = "SELECT * FROM reserva_camas WHERE id_cama = $id";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    echo json_encode("Não é possível excluir! Essa cama possui reservas vinculadas.");
    exit;
}

// Exclui a cama
$sql = "DELETE FROM camas WHERE id_cama = $id";

if (mysqli_query($conexao, $sql) && mysqli_affected_rows($conexao) > 0) {
    echo json_encode("Cama excluída com sucesso!");
} else {
    echo json_encode("Erro ao excluir cama!");
}
?>

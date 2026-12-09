
<?php
include "../include/conexao.php";

$id = intval($_POST['id_reserva']);

// Exclui os pagamentos da reserva
$sql = "DELETE FROM pagamentos WHERE id_reserva = $id";
$pagamentos = mysqli_query($conexao, $sql);

// Exclui as camas vinculadas à reserva
$sql = "DELETE FROM reserva_camas WHERE id_reserva = $id";
$camas = mysqli_query($conexao, $sql);

// Exclui a reserva
$sql = "DELETE FROM reservas WHERE id_reserva = $id";
$reserva = mysqli_query($conexao, $sql);

if ($pagamentos && $camas && $reserva && mysqli_affected_rows($conexao) > 0) {
    echo json_encode("Reserva excluída com sucesso!");
} else {
    echo json_encode("Erro ao excluir reserva!");
}
?>

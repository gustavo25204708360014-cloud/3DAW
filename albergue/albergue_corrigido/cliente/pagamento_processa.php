
<?php
include "../include/conexao.php";

$id_reserva = $_POST['id_reserva'];

$sql = "SELECT * FROM reservas WHERE id_reserva = $id_reserva";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {

    $reserva = mysqli_fetch_assoc($resultado);

    $valor = $reserva['valor_total'];

    $sql = "INSERT INTO pagamentos
    (id_reserva, valor, status)
    VALUES
    ($id_reserva, $valor, 'aprovado')";

    if (mysqli_query($conexao, $sql)) {

        $sql = "UPDATE reservas
                SET status = 'confirmada'
                WHERE id_reserva = $id_reserva";

        mysqli_query($conexao, $sql);

        echo json_encode("Pagamento realizado com sucesso!");

    } else {
        echo json_encode("Erro ao registrar pagamento!");
    }

} else {
    echo json_encode("Reserva não encontrada!");
}
?>

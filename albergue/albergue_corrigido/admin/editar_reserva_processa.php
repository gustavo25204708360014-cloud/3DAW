
<?php
include "../include/conexao.php";

$id = intval($_POST['id_reserva']);
$entrada = $_POST['entrada'];
$saida = $_POST['saida'];
$status = $_POST['status'];

if (strtotime($saida) <= strtotime($entrada)) {
    echo json_encode("A data de saída deve ser depois da entrada!");
    exit;
}

if (!in_array($status, ['pendente', 'confirmada', 'cancelada'])) {
    echo json_encode("Status inválido!");
    exit;
}

$dias = (strtotime($saida) - strtotime($entrada)) / 86400;

// Busca o valor das diárias das camas reservadas
$sql = "SELECT SUM(quartos.valor_diaria) AS valor_diaria
        FROM reserva_camas
        INNER JOIN camas ON reserva_camas.id_cama = camas.id_cama
        INNER JOIN quartos ON camas.id_quarto = quartos.id_quarto
        WHERE reserva_camas.id_reserva = $id";

$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_assoc($resultado);

if (!$dados || $dados['valor_diaria'] == null) {
    echo json_encode("Não foi possível calcular o valor da reserva!");
    exit;
}

$valor_total = $dados['valor_diaria'] * $dias;

$sql = "UPDATE reservas SET
        data_entrada = '$entrada',
        data_saida = '$saida',
        valor_total = '$valor_total',
        status = '$status'
        WHERE id_reserva = $id";

if (mysqli_query($conexao, $sql)) {
    echo json_encode("Reserva atualizada com sucesso!");
} else {
    echo json_encode("Erro ao atualizar reserva!");
}
?>

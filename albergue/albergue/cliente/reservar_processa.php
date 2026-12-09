
<?php
include "../include/conexao.php";

$id_quarto = intval($_POST['id_quarto']);
$id_cama = intval($_POST['id_cama']);
$entrada = $_POST['entrada'];
$saida = $_POST['saida'];

// Por enquanto, usuário fixo para teste
$id_usuario = 1;

// Verifica as datas
if (strtotime($saida) <= strtotime($entrada) || !$entrada || !$saida) {
    echo json_encode("Datas inválidas!");
    exit;
}

// Verifica se a cama existe, está ativa e pertence ao quarto
$sql = "SELECT camas.*, quartos.valor_diaria
        FROM camas
        INNER JOIN quartos ON camas.id_quarto = quartos.id_quarto
        WHERE camas.id_cama = $id_cama
        AND camas.id_quarto = $id_quarto
        AND camas.status = 1";

$resultado = mysqli_query($conexao, $sql);
$cama = mysqli_fetch_assoc($resultado);

if (!$cama) {
    echo json_encode("Cama não encontrada ou inativa!");
    exit;
}

// Verifica se existe outra reserva no mesmo período
$sql = "SELECT reservas.id_reserva
        FROM reserva_camas
        INNER JOIN reservas
        ON reserva_camas.id_reserva = reservas.id_reserva
        WHERE reserva_camas.id_cama = $id_cama
        AND reservas.status != 'cancelada'
        AND reservas.data_entrada < '$saida'
        AND reservas.data_saida > '$entrada'";

$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    echo json_encode("Essa cama já está reservada nesse período!");
    exit;
}

// Calcula o valor da hospedagem
$dias = (strtotime($saida) - strtotime($entrada)) / 86400;
$valor_total = $dias * $cama['valor_diaria'];

// Cadastra a reserva
$sql = "INSERT INTO reservas
        (id_usuario, data_entrada, data_saida, valor_total, status)
        VALUES
        ($id_usuario, '$entrada', '$saida', $valor_total, 'pendente')";

if (mysqli_query($conexao, $sql)) {

    $id_reserva = mysqli_insert_id($conexao);

    // Vincula a cama à reserva
    $sql = "INSERT INTO reserva_camas (id_reserva, id_cama)
            VALUES ($id_reserva, $id_cama)";

    if (mysqli_query($conexao, $sql)) {
        echo json_encode($id_reserva);
    } else {
        // Remove a reserva se não conseguir vincular a cama
        mysqli_query($conexao, "DELETE FROM reservas WHERE id_reserva = $id_reserva");

        echo json_encode("Erro ao vincular a cama à reserva!");
    }

} else {
    echo json_encode("Erro ao realizar reserva!");
}
?>

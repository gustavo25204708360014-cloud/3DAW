<?php
session_start();
include "conexao.php";

if (!isset($_SESSION['id_usuario'])) {
    die("Faça login para continuar.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_reserva = (int) $_POST['id_reserva'];
    $forma_pagamento = $_POST['forma_pagamento'];
    $id_usuario = (int) $_SESSION['id_usuario'];

    $sql = "SELECT * FROM reservas WHERE id_reserva = $id_reserva AND id_usuario = $id_usuario";
    $resultado = mysqli_query($conexao, $sql);
    $reserva = mysqli_fetch_assoc($resultado);

    if (!$reserva) {
        die("Reserva não encontrada.");
    }

    // Apenas registra a solicitação. Não confirma pagamento bancário real.
    $sql = "INSERT INTO pagamentos (id_reserva, valor, forma_pagamento, status, codigo_transacao, data_pagamento)
            VALUES ($id_reserva, {$reserva['valor_total']}, '$forma_pagamento', 'aguardando', '', NULL)";

    if (mysqli_query($conexao, $sql)) {
        echo "Pagamento registrado como aguardando. Nenhuma transação bancária foi realizada.";
    } else {
        echo "Erro ao registrar pagamento.";
    }
} else {
    echo "Envie os dados do pagamento pelo formulário.";
}
?>
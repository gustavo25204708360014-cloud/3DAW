<?php
include "../verificar_admin.php";
include "../conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $acao = $_POST['acao'];

    if ($acao == 'cadastrar') {
        $id_quarto = (int) $_POST['id_quarto'];
        $identificacao = $_POST['identificacao'];
        $status = (int) $_POST['status'];
        $sql = "INSERT INTO camas (id_quarto, identificacao, status)
                VALUES ($id_quarto, '$identificacao', $status)";
    } elseif ($acao == 'editar') {
        $id_cama = (int) $_POST['id_cama'];
        $identificacao = $_POST['identificacao'];
        $status = (int) $_POST['status'];
        $sql = "UPDATE camas SET identificacao = '$identificacao', status = $status WHERE id_cama = $id_cama";
    } elseif ($acao == 'desativar') {
        $id_cama = (int) $_POST['id_cama'];
        $sql = "UPDATE camas SET status = 0 WHERE id_cama = $id_cama";
    } else {
        die("Ação inválida.");
    }

    if (mysqli_query($conexao, $sql)) {
        echo "Operação realizada.";
    } else {
        echo "Erro ao alterar cama.";
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $sql = "SELECT c.*, q.identificacao AS quarto FROM camas c INNER JOIN quartos q ON q.id_quarto = c.id_quarto";
    $resultado = mysqli_query($conexao, $sql);
    while ($cama = mysqli_fetch_assoc($resultado)) {
        echo htmlspecialchars($cama['identificacao']) . " - Quarto " .
             htmlspecialchars($cama['quarto']) . " - Status: " . $cama['status'] . "<br>";
    }
}
?>
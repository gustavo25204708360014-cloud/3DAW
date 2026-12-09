
<?php
include "../include/conexao.php";

$id = intval($_POST['id_cama']);
$id_quarto = intval($_POST['id_quarto']);
$identificacao = $_POST['identificacao'];
$descricao = $_POST['descricao'];
$status = intval($_POST['status']);

if ($id <= 0 || $id_quarto <= 0 || $identificacao == "") {
    echo json_encode("Preencha os campos corretamente!");
    exit;
}

if ($status != 0 && $status != 1) {
    echo json_encode("Status inválido!");
    exit;
}

// Verifica se o quarto existe
$sql = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
$resultado = mysqli_query($conexao, $sql);
$quarto = mysqli_fetch_assoc($resultado);

if (!$quarto) {
    echo json_encode("Quarto não encontrado!");
    exit;
}

// Conta as camas do quarto, sem contar a cama atual
$sql = "SELECT COUNT(*) AS total FROM camas
        WHERE id_quarto = $id_quarto AND id_cama != $id";

$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_assoc($resultado);

if ($dados['total'] >= $quarto['quantidade_vagas']) {
    echo json_encode("Esse quarto já atingiu o limite de camas!");
    exit;
}

// Atualiza a cama
$sql = "UPDATE camas SET
        id_quarto = $id_quarto,
        identificacao = '$identificacao',
        descricao = '$descricao',
        status = $status
        WHERE id_cama = $id";

if (mysqli_query($conexao, $sql)) {
    echo json_encode("Cama atualizada com sucesso!");
} else {
    echo json_encode("Erro ao atualizar cama!");
}
?>

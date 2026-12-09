
<?php
include "../include/conexao.php";

$id_quarto = intval($_POST['id_quarto']);
$identificacao = $_POST['identificacao'];
$descricao = $_POST['descricao'];

if ($id_quarto <= 0 || $identificacao == "") {
    echo json_encode("Preencha os campos corretamente!");
    exit;
}

// Busca a quantidade de vagas do quarto
$sql = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
$resultado = mysqli_query($conexao, $sql);
$quarto = mysqli_fetch_assoc($resultado);

if (!$quarto) {
    echo json_encode("Quarto não encontrado!");
    exit;
}

// Conta quantas camas já existem no quarto
$sql = "SELECT COUNT(*) AS total FROM camas WHERE id_quarto = $id_quarto";
$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_assoc($resultado);

if ($dados['total'] >= $quarto['quantidade_vagas']) {
    echo json_encode("Esse quarto já atingiu o limite de camas!");
    exit;
}

// Cadastra a cama
$sql = "INSERT INTO camas (id_quarto, identificacao, descricao, status)
        VALUES ($id_quarto, '$identificacao', '$descricao', 1)";

if (mysqli_query($conexao, $sql)) {
    echo json_encode("Cama cadastrada com sucesso!");
} else {
    echo json_encode("Erro ao cadastrar cama!");
}
?>


<?php
include "../include/conexao.php";

$id = intval($_POST['id_quarto']);
$identificacao = $_POST['identificacao'];
$andar = intval($_POST['andar']);
$vagas = intval($_POST['quantidade_vagas']);
$valor = floatval($_POST['valor_diaria']);

if ($identificacao == "" || $andar < 0 || $valor <= 0) {
    echo json_encode("Preencha os campos corretamente!");
    exit;
}

if ($vagas != 4 && $vagas != 8 && $vagas != 12) {
    echo json_encode("Quantidade de vagas inválida!");
    exit;
}

// Quartos de 4 e 12 vagas possuem banheiro
$banheiro = ($vagas == 4 || $vagas == 12) ? 1 : 0;

$sql = "UPDATE quartos SET
        identificacao = '$identificacao',
        andar = $andar,
        quantidade_vagas = $vagas,
        banheiro = $banheiro,
        valor_diaria = $valor
        WHERE id_quarto = $id";

if (mysqli_query($conexao, $sql)) {
    echo json_encode("Quarto atualizado com sucesso!");
} else {
    echo json_encode("Erro ao atualizar quarto!");
}
?>

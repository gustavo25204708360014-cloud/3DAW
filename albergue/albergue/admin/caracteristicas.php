<?php
include "../verificar_admin.php";
include "conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_quarto = (int) $_POST['id_quarto'];
    $banheiro = isset($_POST['banheiro']) ? 1 : 0;
    $geladeira = isset($_POST['geladeira']) ? 1 : 0;
    $acessivel = isset($_POST['acessivel']) ? 1 : 0;
    $ar_condicionado = isset($_POST['ar_condicionado']) ? 1 : 0;
    $descricao = $_POST['descricao'];

    $sql = "SELECT * FROM caracteristicas_quarto WHERE id_quarto = $id_quarto";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $sql = "UPDATE caracteristicas_quarto SET banheiro = $banheiro, geladeira = $geladeira,
                acessivel = $acessivel, ar_condicionado = $ar_condicionado,
                descricao = '$descricao' WHERE id_quarto = $id_quarto";
    } else {
        $sql = "INSERT INTO caracteristicas_quarto (id_quarto, banheiro, geladeira, acessivel, ar_condicionado, descricao)
                VALUES ($id_quarto, $banheiro, $geladeira, $acessivel, $ar_condicionado, '$descricao')";
    }

    if (mysqli_query($conexao, $sql)) {
        echo "Características salvas.";
    } else {
        echo "Erro ao salvar características.";
    }
} else {
    echo "Envie os dados pelo formulário.";
}
?>
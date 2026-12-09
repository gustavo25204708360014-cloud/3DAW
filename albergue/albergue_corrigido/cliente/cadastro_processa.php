
<?php
include "../include/conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, telefone, senha, nivel)
        VALUES ('$nome', '$email', '$telefone', '$senha', 'cliente')";

if (mysqli_query($conexao, $sql)) {
    echo json_encode("Cadastro realizado com sucesso!");
} else {
    echo json_encode("Erro ao cadastrar! Verifique se o e-mail já existe.");
}
?>

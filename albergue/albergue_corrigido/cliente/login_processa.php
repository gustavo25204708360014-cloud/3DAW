
<?php
include "../include/conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = '$email'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    $usuario = mysqli_fetch_assoc($resultado);

    if (password_verify($senha, $usuario['senha'])) {
        echo json_encode($usuario['nivel']);
    } else {
        echo json_encode("Senha incorreta!");
    }
} else {
    echo json_encode("E-mail não encontrado!");
}
?>

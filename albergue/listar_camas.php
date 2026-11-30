<?php
include("includes/conexao.php");

$select_cama = "SELECT * FROM cama";
$resultado = mysqli_query($con, $select_cama);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listar Camas</title>
</head>
<body>

<h2>Lista de Camas</h2>

<a href="inserir_cama.php">Inserir nova cama</a>

<table>
    <tr>
        <th>ID Cama</th>
        <th>ID Quarto</th>
        <th>ID Característica</th>
        <th>Status</th>
        <th>Atualizar</th>
        <th>Excluir</th>
    </tr>

    <?php while($linha = mysqli_fetch_assoc($resultado)){?>

    <tr>
        <td><?php echo $linha['id_cama']; ?></td>
        <td><?php echo $linha['id_quarto']; ?></td>
        <td><?php echo $linha['id_carac']; ?></td>
        <td><?php echo $linha['status']; ?></td>

        <td>
            <a href="atualizar_cama.php?id_cama=<?php echo $linha['id_cama'];?>" >  Atualizar </a>
        </td>
        <td>
            <a href="excluir_cama.php?id_cama=<?php echo $linha['id_cama']; ?>"> Excluir </a>
        </td>
    </tr>

    <?php}?>

</table>
</body>
</html>

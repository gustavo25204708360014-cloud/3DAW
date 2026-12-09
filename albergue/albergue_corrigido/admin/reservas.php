<?php
include "../include/conexao.php";

$sql = "SELECT reservas.*, usuarios.nome
        FROM reservas
        INNER JOIN usuarios ON reservas.id_usuario = usuarios.id_usuario";

$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>



<h1>Gerenciar Reservas</h1>

<a href="index.php">Voltar</a>

<hr>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Entrada</th>
        <th>Saída</th>
        <th>Valor</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>

    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while ($reserva = mysqli_fetch_assoc($resultado)) {
    ?>

    <tr>
        <td><?php echo $reserva['id_reserva']; ?></td>
        <td><?php echo $reserva['nome']; ?></td>
        <td><?php echo $reserva['data_entrada']; ?></td>
        <td><?php echo $reserva['data_saida']; ?></td>
        <td>R$ <?php echo $reserva['valor_total']; ?></td>
        <td><?php echo $reserva['status']; ?></td>

        <td>
            <a href="editar_reserva.php?id=<?php echo $reserva['id_reserva']; ?>">
                Editar
            </a>

            <form onsubmit="return Excluir(this)">
                <input type="hidden" name="id_reserva"
                       value="<?php echo $reserva['id_reserva']; ?>">

                <button type="submit">Excluir</button>
            </form>
        </td>
    </tr>

    <?php
        }
    } else {
        echo "<tr><td colspan='7'>Nenhuma reserva encontrada.</td></tr>";
    }
    ?>
</table>

<p id="msg"></p>

<script>
function Excluir(form) {
    if (!confirm("Deseja realmente excluir esta reserva?")) {
        return false;
    }

    var id = form.id_reserva.value;

    var ajax = new XMLHttpRequest();

    ajax.open("POST", "excluir_reserva_processa.php", true);
    ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    ajax.onload = function() {
        var resposta = JSON.parse(ajax.responseText);

        document.getElementById("msg").innerHTML = resposta;

        if (resposta == "Reserva excluída com sucesso!") {
            location.reload();
        }
    };

    ajax.send("id_reserva=" + encodeURIComponent(id));

    return false;
}
</script>

    
</body>
</html>
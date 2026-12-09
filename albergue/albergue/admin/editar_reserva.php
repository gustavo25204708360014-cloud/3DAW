
<?php
include "../include/conexao.php";

$id = intval($_GET['id']);

$sql = "SELECT * FROM reservas WHERE id_reserva = $id";
$resultado = mysqli_query($conexao, $sql);
$reserva = mysqli_fetch_assoc($resultado);
?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Editar Reserva</h1>

<a href="reservas.php">Voltar</a>

<hr>

<?php if ($reserva) { ?>

<form onsubmit="return Editar()">

    <input type="hidden" id="id_reserva"
           value="<?php echo $reserva['id_reserva']; ?>">

    <label>Data de entrada:</label>
    <input type="date" id="entrada"
           value="<?php echo $reserva['data_entrada']; ?>" required>

    <br><br>

    <label>Data de saída:</label>
    <input type="date" id="saida"
           value="<?php echo $reserva['data_saida']; ?>" required>

    <br><br>

    <label>Status:</label>
    <select id="status">
        <option value="pendente"
            <?php if ($reserva['status'] == 'pendente') echo 'selected'; ?>>
            Pendente
        </option>

        <option value="confirmada"
            <?php if ($reserva['status'] == 'confirmada') echo 'selected'; ?>>
            Confirmada
        </option>

        <option value="cancelada"
            <?php if ($reserva['status'] == 'cancelada') echo 'selected'; ?>>
            Cancelada
        </option>
    </select>

    <br><br>

    <button type="submit">Salvar alterações</button>

</form>

<p id="msg"></p>

<?php } else { ?>

<p>Reserva não encontrada.</p>

<?php } ?>

<script>
function Editar() {
    var id = document.getElementById("id_reserva").value;
    var entrada = document.getElementById("entrada").value;
    var saida = document.getElementById("saida").value;
    var status = document.getElementById("status").value;

    if (entrada == "" || saida == "") {
        document.getElementById("msg").innerHTML = "Preencha as datas!";
        return false;
    }

    var ajax = new XMLHttpRequest();

    ajax.open("POST", "editar_reserva_processa.php", true);
    ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    ajax.onload = function() {
        var resposta = JSON.parse(ajax.responseText);

        document.getElementById("msg").innerHTML = resposta;

        if (resposta == "Reserva atualizada com sucesso!") {
            setTimeout(function() {
                window.location.href = "reservas.php";
            }, 1000);
        }
    };

    ajax.send(
        "id_reserva=" + encodeURIComponent(id) +
        "&entrada=" + encodeURIComponent(entrada) +
        "&saida=" + encodeURIComponent(saida) +
        "&status=" + encodeURIComponent(status)
    );

    return false;
}
</script>

    
</body>
</html>

<?php
include "../include/conexao.php";

$id_quarto = $_GET['id'];

$sql = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
$resultado = mysqli_query($conexao, $sql);
$quarto = mysqli_fetch_assoc($resultado);

$sql = "SELECT * FROM camas WHERE id_quarto = $id_quarto AND status = 1";
$camas = mysqli_query($conexao, $sql);
?>


<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>


    <h2>Reservar vaga</h2>

    <p>Quarto: <?php echo $quarto['identificacao']; ?></p>
    <p>Diária: R$ <?php echo $quarto['valor_diaria']; ?></p>

    <form onsubmit="return Reservar()">

        <input type="hidden" id="id_quarto" value="<?php echo $id_quarto; ?>">

        Vaga:<br>
        <select id="id_cama" required>
            <option value="">Selecione</option>

            <?php while ($cama = mysqli_fetch_assoc($camas)) { ?>
                <option value="<?php echo $cama['id_cama']; ?>">
                    <?php echo $cama['identificacao']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        Data de entrada:<br>
        <input type="date" id="entrada" required>

        <br><br>

        Data de saída:<br>
        <input type="date" id="saida" required>

        <br><br>

        <button type="submit">Reservar</button>

    </form>

    <p id="msg"></p>

    <script>
        function Reservar() {

            let id_quarto = document.getElementById("id_quarto").value;
            let id_cama = document.getElementById("id_cama").value;
            let entrada = document.getElementById("entrada").value;
            let saida = document.getElementById("saida").value;

            if (id_cama == "" || entrada == "" || saida == "") {
                alert("Preencha todos os campos!");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                    let resp = JSON.parse(this.responseText);

                    if (Number.isInteger(Number(resp)) && Number(resp) > 0) {
                        window.location.href = "pagamento.php?id=" + resp;
                    } else {
                        document.getElementById("msg").textContent = resp;
                    }
                }
            };

            xmlhttp.open("POST", "reservar_processa.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            xmlhttp.send(
                "id_quarto=" + encodeURIComponent(id_quarto) +
                "&id_cama=" + encodeURIComponent(id_cama) +
                "&entrada=" + encodeURIComponent(entrada) +
                "&saida=" + encodeURIComponent(saida)
            );

            return false;
        }
    </script>


</body>

</html>
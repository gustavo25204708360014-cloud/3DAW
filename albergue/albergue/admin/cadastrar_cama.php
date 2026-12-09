
<?php
include "../include/conexao.php";

$sql = "SELECT * FROM quartos";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Cama</title>
</head>
<body>

    <h1>Cadastrar Cama</h1>

    <a href="camas.php">Voltar</a>

    <hr>

    <form onsubmit="return Cadastrar()">

        <label>Quarto:</label>
        <select id="id_quarto" required>
            <option value="">Selecione um quarto</option>

            <?php
            while ($quarto = mysqli_fetch_assoc($resultado)) {
            ?>
                <option value="<?php echo $quarto['id_quarto']; ?>">
                    <?php echo $quarto['identificacao']; ?>
                </option>
            <?php
            }
            ?>
        </select>

        <br><br>

        <label>Identificação da cama:</label>
        <input type="text" id="identificacao" required>

        <br><br>

        <label>Descrição:</label>
        <textarea id="descricao"></textarea>

        <br><br>

        <button type="submit">Cadastrar</button>

    </form>

    <p id="msg"></p>

    <script>
    function Cadastrar() {
        var quarto = document.getElementById("id_quarto").value;
        var identificacao = document.getElementById("identificacao").value;
        var descricao = document.getElementById("descricao").value;

        var ajax = new XMLHttpRequest();

        ajax.open("POST", "cadastrar_cama_processa.php", true);
        ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        ajax.onload = function() {
            var resposta = JSON.parse(ajax.responseText);

            document.getElementById("msg").innerHTML = resposta;

            if (resposta == "Cama cadastrada com sucesso!") {
                setTimeout(function() {
                    window.location.href = "camas.php";
                }, 1000);
            }
        };

        ajax.send(
            "id_quarto=" + encodeURIComponent(quarto) +
            "&identificacao=" + encodeURIComponent(identificacao) +
            "&descricao=" + encodeURIComponent(descricao)
        );

        return false;
    }
    </script>

</body>
</html>

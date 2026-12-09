
<?php
include "../include/conexao.php";

$id = intval($_GET['id']);

$sql = "SELECT * FROM camas WHERE id_cama = $id";
$resultado = mysqli_query($conexao, $sql);
$cama = mysqli_fetch_assoc($resultado);

$sql = "SELECT * FROM quartos";
$quartos = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cama</title>
</head>
<body>

    <h1>Editar Cama</h1>

    <a href="camas.php">Voltar</a>

    <hr>

    <?php if ($cama) { ?>

    <form onsubmit="return Editar()">

        <input type="hidden" id="id_cama"
               value="<?php echo $cama['id_cama']; ?>">

        <label>Quarto:</label>
        <select id="id_quarto" required>

            <?php
            while ($quarto = mysqli_fetch_assoc($quartos)) {
            ?>

                <option value="<?php echo $quarto['id_quarto']; ?>"
                    <?php if ($quarto['id_quarto'] == $cama['id_quarto']) echo 'selected'; ?>>

                    <?php echo $quarto['identificacao']; ?>

                </option>

            <?php
            }
            ?>

        </select>

        <br><br>

        <label>Identificação:</label>
        <input type="text" id="identificacao"
               value="<?php echo $cama['identificacao']; ?>" required>

        <br><br>

        <label>Descrição:</label>
        <textarea id="descricao"><?php echo $cama['descricao']; ?></textarea>

        <br><br>

        <label>Status:</label>
        <select id="status">
            <option value="1" <?php if ($cama['status'] == 1) echo 'selected'; ?>>
                Ativa
            </option>

            <option value="0" <?php if ($cama['status'] == 0) echo 'selected'; ?>>
                Inativa
            </option>
        </select>

        <br><br>

        <button type="submit">Salvar alterações</button>

    </form>

    <p id="msg"></p>

    <?php } else { ?>

        <p>Cama não encontrada.</p>

    <?php } ?>

    <script>
    function Editar() {
        var id = document.getElementById("id_cama").value;
        var quarto = document.getElementById("id_quarto").value;
        var identificacao = document.getElementById("identificacao").value;
        var descricao = document.getElementById("descricao").value;
        var status = document.getElementById("status").value;

        var ajax = new XMLHttpRequest();

        ajax.open("POST", "editar_cama_processa.php", true);
        ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        ajax.onload = function() {
            var resposta = JSON.parse(ajax.responseText);

            document.getElementById("msg").innerHTML = resposta;

            if (resposta == "Cama atualizada com sucesso!") {
                setTimeout(function() {
                    window.location.href = "camas.php";
                }, 1000);
            }
        };

        ajax.send(
            "id_cama=" + encodeURIComponent(id) +
            "&id_quarto=" + encodeURIComponent(quarto) +
            "&identificacao=" + encodeURIComponent(identificacao) +
            "&descricao=" + encodeURIComponent(descricao) +
            "&status=" + encodeURIComponent(status)
        );

        return false;
    }
    </script>

</body>
</html>

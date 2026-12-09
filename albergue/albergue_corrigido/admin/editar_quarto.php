
<?php
include "../include/conexao.php";

$id = intval($_GET['id']);

$sql = "SELECT * FROM quartos WHERE id_quarto = $id";
$resultado = mysqli_query($conexao, $sql);
$quarto = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Quarto</title>
</head>
<body>

    <h1>Editar Quarto</h1>

    <a href="quartos.php">Voltar</a>

    <hr>

    <?php if ($quarto) { ?>

    <form onsubmit="return Editar()">

        <input type="hidden" id="id_quarto"
               value="<?php echo $quarto['id_quarto']; ?>">

        <label>Identificação:</label>
        <input type="text" id="identificacao"
               value="<?php echo $quarto['identificacao']; ?>" required>

        <br><br>

        <label>Andar:</label>
        <input type="number" id="andar"
               value="<?php echo $quarto['andar']; ?>" required>

        <br><br>

        <label>Quantidade de vagas:</label>
        <select id="quantidade_vagas" required>
            <option value="4" <?php if ($quarto['quantidade_vagas'] == 4) echo 'selected'; ?>>4 vagas</option>
            <option value="8" <?php if ($quarto['quantidade_vagas'] == 8) echo 'selected'; ?>>8 vagas</option>
            <option value="12" <?php if ($quarto['quantidade_vagas'] == 12) echo 'selected'; ?>>12 vagas</option>
        </select>

        <br><br>

        <label>Valor da diária:</label>
        <input type="number" id="valor_diaria" step="0.01" min="0.01"
               value="<?php echo $quarto['valor_diaria']; ?>" required>

        <br><br>

        <button type="submit">Salvar alterações</button>

    </form>

    <p id="msg"></p>

    <?php } else { ?>

    <p>Quarto não encontrado.</p>

    <?php } ?>

    <script>
    function Editar() {
        var id = document.getElementById("id_quarto").value;
        var identificacao = document.getElementById("identificacao").value;
        var andar = document.getElementById("andar").value;
        var vagas = document.getElementById("quantidade_vagas").value;
        var valor = document.getElementById("valor_diaria").value;

        var ajax = new XMLHttpRequest();

        ajax.open("POST", "editar_quarto_processa.php", true);
        ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        ajax.onload = function() {
            var resposta = JSON.parse(ajax.responseText);

            document.getElementById("msg").innerHTML = resposta;

            if (resposta == "Quarto atualizado com sucesso!") {
                setTimeout(function() {
                    window.location.href = "quartos.php";
                }, 1000);
            }
        };

        ajax.send(
            "id_quarto=" + encodeURIComponent(id) +
            "&identificacao=" + encodeURIComponent(identificacao) +
            "&andar=" + encodeURIComponent(andar) +
            "&quantidade_vagas=" + encodeURIComponent(vagas) +
            "&valor_diaria=" + encodeURIComponent(valor)
        );

        return false;
    }
    </script>

</body>
</html>

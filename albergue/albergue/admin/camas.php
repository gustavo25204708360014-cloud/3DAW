
<?php
include "../include/conexao.php";

$sql = "SELECT camas.*, quartos.identificacao AS quarto
        FROM camas
        INNER JOIN quartos ON camas.id_quarto = quartos.id_quarto";

$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camas</title>
</head>
<body>

    <h1>Gerenciar Camas</h1>

    <a href="index.php">Voltar</a> |
    <a href="cadastrar_cama.php">Cadastrar cama</a>

    <hr>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Identificação</th>
            <th>Quarto</th>
            <th>Descrição</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>

        <?php
        if (mysqli_num_rows($resultado) > 0) {
            while ($cama = mysqli_fetch_assoc($resultado)) {
        ?>

        <tr>
            <td><?php echo $cama['id_cama']; ?></td>
            <td><?php echo $cama['identificacao']; ?></td>
            <td><?php echo $cama['quarto']; ?></td>
            <td><?php echo $cama['descricao']; ?></td>
            <td><?php echo $cama['status'] == 1 ? "Ativa" : "Inativa"; ?></td>

            <td>
                <a href="editar_cama.php?id=<?php echo $cama['id_cama']; ?>">
                    Editar
                </a>

                <form onsubmit="return Excluir(this)">
                    <input type="hidden" name="id_cama"
                           value="<?php echo $cama['id_cama']; ?>">

                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>

        <?php
            }
        } else {
            echo "<tr><td colspan='6'>Nenhuma cama cadastrada.</td></tr>";
        }
        ?>
    </table>

    <p id="msg"></p>

    <script>
    function Excluir(form) {
        if (!confirm("Deseja realmente excluir esta cama?")) {
            return false;
        }

        var id = form.id_cama.value;
        var ajax = new XMLHttpRequest();

        ajax.open("POST", "excluir_cama_processa.php", true);
        ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        ajax.onload = function() {
            var resposta = JSON.parse(ajax.responseText);

            document.getElementById("msg").innerHTML = resposta;

            if (resposta == "Cama excluída com sucesso!") {
                location.reload();
            }
        };

        ajax.send("id_cama=" + encodeURIComponent(id));

        return false;
    }
    </script>

</body>
</html>

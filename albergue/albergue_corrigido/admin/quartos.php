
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
    <title>Quartos</title>
</head>
<body>

    <h1>Gerenciar Quartos</h1>

    <a href="index.php">Voltar</a> |
    <a href="cadastrar_quarto.php">Cadastrar quarto</a>

    <hr>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Identificação</th>
            <th>Andar</th>
            <th>Vagas</th>
            <th>Banheiro</th>
            <th>Diária</th>
            <th>Ações</th>
        </tr>

        <?php
        if (mysqli_num_rows($resultado) > 0) {
            while ($quarto = mysqli_fetch_assoc($resultado)) {
        ?>

        <tr>
            <td><?php echo $quarto['id_quarto']; ?></td>
            <td><?php echo $quarto['identificacao']; ?></td>
            <td><?php echo $quarto['andar']; ?></td>
            <td><?php echo $quarto['quantidade_vagas']; ?></td>
            <td><?php echo $quarto['banheiro'] == 1 ? "Sim" : "Não"; ?></td>
            <td>R$ <?php echo $quarto['valor_diaria']; ?></td>

            <td>
                <a href="editar_quarto.php?id=<?php echo $quarto['id_quarto']; ?>">
                    Editar
                </a>

                <form onsubmit="return Excluir(this)">
                    <input type="hidden" name="id_quarto"
                           value="<?php echo $quarto['id_quarto']; ?>">

                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>

        <?php
            }
        } else {
            echo "<tr><td colspan='7'>Nenhum quarto cadastrado.</td></tr>";
        }
        ?>
    </table>

    <p id="msg"></p>

    <script>
    function Excluir(form) {
        if (!confirm("Deseja realmente excluir este quarto?")) {
            return false;
        }

        var id = form.id_quarto.value;
        var ajax = new XMLHttpRequest();

        ajax.open("POST", "excluir_quarto_processa.php", true);
        ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        ajax.onload = function() {
            var resposta = JSON.parse(ajax.responseText);

            document.getElementById("msg").innerHTML = resposta;

            if (resposta == "Quarto excluído com sucesso!") {
                location.reload();
            }
        };

        ajax.send("id_quarto=" + encodeURIComponent(id));

        return false;
    }
    </script>

</body>
</html>

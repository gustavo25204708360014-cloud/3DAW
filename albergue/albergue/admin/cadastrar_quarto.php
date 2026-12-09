
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Quarto</title>
</head>
<body>

    <h1>Cadastrar Quarto</h1>

    <a href="quartos.php">Voltar</a>

    <hr>

    <form onsubmit="return Cadastrar()">

        <label>Identificação:</label>
        <input type="text" id="identificacao" required>

        <br><br>

        <label>Andar:</label>
        <input type="number" id="andar" required>

        <br><br>

        <label>Quantidade de vagas:</label>
        <select id="quantidade_vagas" required>
            <option value="">Selecione</option>
            <option value="4">4 vagas</option>
            <option value="8">8 vagas</option>
            <option value="12">12 vagas</option>
        </select>

        <br><br>

        <label>Valor da diária:</label>
        <input type="number" id="valor_diaria" step="0.01" min="0.01" required>

        <br><br>

        <button type="submit">Cadastrar</button>

    </form>

    <p id="msg"></p>

    <script>
    function Cadastrar() {
        var identificacao = document.getElementById("identificacao").value;
        var andar = document.getElementById("andar").value;
        var vagas = document.getElementById("quantidade_vagas").value;
        var valor = document.getElementById("valor_diaria").value;

        var ajax = new XMLHttpRequest();

        ajax.open("POST", "cadastrar_quarto_processa.php", true);
        ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        ajax.onload = function() {
            var resposta = JSON.parse(ajax.responseText);

            document.getElementById("msg").innerHTML = resposta;

            if (resposta == "Quarto cadastrado com sucesso!") {
                setTimeout(function() {
                    window.location.href = "quartos.php";
                }, 1000);
            }
        };

        ajax.send(
            "identificacao=" + encodeURIComponent(identificacao) +
            "&andar=" + encodeURIComponent(andar) +
            "&quantidade_vagas=" + encodeURIComponent(vagas) +
            "&valor_diaria=" + encodeURIComponent(valor)
        );

        return false;
    }
    </script>

</body>
</html>

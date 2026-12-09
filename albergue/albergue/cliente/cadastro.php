<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h2>Cadastro - Albergue</h2>

<form onsubmit="return Cadastro()">

    Nome:<br>
    <input type="text" id="nome"><br><br>

    E-mail:<br>
    <input type="email" id="email"><br><br>

    Telefone:<br>
    <input type="text" id="telefone"><br><br>

    Senha:<br>
    <input type="password" id="senha"><br><br>

    <button type="submit">Cadastrar</button>

</form>

<p id="msg"></p>

<a href="login.php">Já tenho uma conta?</a>

<script>
function Cadastro() {
    let nome = document.getElementById("nome").value;
    let email = document.getElementById("email").value;
    let telefone = document.getElementById("telefone").value;
    let senha = document.getElementById("senha").value;

    if (nome === "" || email === "" || senha === "") {
        alert("Preencha todos os campos obrigatórios!");
        return false;
    }

    let xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            let resp = JSON.parse(this.responseText);
            document.getElementById("msg").textContent = resp;

            if (resp == "Cadastro realizado com sucesso!") {
                document.querySelector("form").reset();
            }
        }
    };

    xmlhttp.open("POST", "cadastro_processa.php", true);
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xmlhttp.send(
        "nome=" + encodeURIComponent(nome) +
        "&email=" + encodeURIComponent(email) +
        "&telefone=" + encodeURIComponent(telefone) +
        "&senha=" + encodeURIComponent(senha)
    );

    return false;
}
</script>

</body>
</html>
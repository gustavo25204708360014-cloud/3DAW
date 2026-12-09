<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<h2>Login - Albergue</h2>

<form onsubmit="return Login()">

    E-mail:<br>
    <input type="email" id="email"><br><br>

    Senha:<br>
    <input type="password" id="senha"><br><br>

    <button type="submit">Entrar</button>

</form>

<p id="msg"></p>

<a href="cadastro.php">Cadastrar</a>

<script>
function Login() {
    let email = document.getElementById("email").value;
    let senha = document.getElementById("senha").value;

    if (email === "" || senha === "") {
        alert("Preencha todos os campos!");
        return false;
    }

    let xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            let resp = JSON.parse(this.responseText);

            if (resp == "administrador") {
                window.location.href = "admin/index.php";
            } else if (resp == "cliente") {
                window.location.href = "index.php";
            } else {
                document.getElementById("msg").textContent = resp;
            }
        }
    };

    xmlhttp.open("POST", "login_processa.php", true);
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("email=" + encodeURIComponent(email) + "&senha=" + encodeURIComponent(senha));

    return false;
}
</script>

    
</body>
</html>

<?php
include "../include/conexao.php";

$id_reserva = $_GET['id'];

$sql = "SELECT * FROM reservas WHERE id_reserva = $id_reserva";
$resultado = mysqli_query($conexao, $sql);
$reserva = mysqli_fetch_assoc($resultado);
?>

<h2>Pagamento da Reserva</h2>

<p>Reserva: <?php echo $reserva['id_reserva']; ?></p>
<p>Entrada: <?php echo $reserva['data_entrada']; ?></p>
<p>Saída: <?php echo $reserva['data_saida']; ?></p>
<p>Valor total: R$ <?php echo $reserva['valor_total']; ?></p>

<hr>

<h3>Dados do cartão</h3>

<form onsubmit="return Pagar()">

    <input type="hidden" id="id_reserva"
    value="<?php echo $reserva['id_reserva']; ?>">

    Nome no cartão:<br>
    <input type="text" id="nome" required><br><br>

    Número do cartão:<br>
    <input type="text" id="cartao" required><br><br>

    Validade:<br>
    <input type="month" id="validade" required><br><br>

    CVV:<br>
    <input type="password" id="cvv" maxlength="4" required><br><br>

    <button type="submit">Confirmar pagamento</button>

</form>

<p id="msg"></p>

<script>
function Pagar() {

    let id_reserva = document.getElementById("id_reserva").value;
    let nome = document.getElementById("nome").value;
    let cartao = document.getElementById("cartao").value;
    let validade = document.getElementById("validade").value;
    let cvv = document.getElementById("cvv").value;

    if (nome == "" || cartao == "" || validade == "" || cvv == "") {
        alert("Preencha todos os campos!");
        return false;
    }

    let xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function() {

        if (this.readyState == 4 && this.status == 200) {
            let resp = JSON.parse(this.responseText);

            document.getElementById("msg").textContent = resp;

            if (resp == "Pagamento realizado com sucesso!") {
                setTimeout(function() {
                    window.location.href = "index.php";
                }, 1500);
            }
        }
    };

    xmlhttp.open("POST", "pagamento_processa.php", true);
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xmlhttp.send(
        "id_reserva=" + encodeURIComponent(id_reserva) +
        "&nome=" + encodeURIComponent(nome) +
        "&cartao=" + encodeURIComponent(cartao) +
        "&validade=" + encodeURIComponent(validade) +
        "&cvv=" + encodeURIComponent(cvv)
    );

    return false;
}
</script>

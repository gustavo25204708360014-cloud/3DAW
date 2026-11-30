<?php
include("includes/conexao.php");

$id_cama = $_GET['id_cama'];

$select_camas = "SELECT * FROM cama WHERE id_cama = ?";
$stmt = $con->prepare($select_camas);
$stmt->bind_param("i", $id_cama);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($dados = mysqli_fetch_assoc($result)) {
    $id_cama = $dados["id_cama"];
    $id_quarto = $dados["id_quarto"];
    $id_carac = $dados["id_carac"];
    $status = $dados["status"];
} else {
    die("Cama não encontrada!");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Cama</title>
</head>
<body>

    <h2>Atualizar Cama</h2>

    <form onsubmit="event.preventDefault(); enviarCama();">

        ID Cama: <input type="text" id="id_cama" value="<?php echo $id_cama; ?>" readonly>

        <br><br>

        ID Quarto:<input type="text" id="id_quarto" value="<?php echo $id_quarto; ?>">

        <br><br>

        ID Característica: <input type="text" id="id_carac" value="<?php echo $id_carac; ?>">

        <br><br>

        Status:
        <select id="status">
            <option value="ocupado" <?php if($status == "ocupado") echo "selected"; ?>>
                Ocupado
            </option>

            <option value="desocupado" <?php if($status == "desocupado") echo "selected"; ?>>
                Desocupado
            </option>
        </select>

        <br><br>

        <input type="submit" value="Enviar">

    </form>

<script>

function enviarCama() {

    let idcama = document.getElementById("id_cama").value;
    let idquarto = document.getElementById("id_quarto").value;
    let idcarac = document.getElementById("id_carac").value;
    let status = document.getElementById("status").value;

    let xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function() {

        if (xhr.readyState == 4 && xhr.status == 200) {

            if (xhr.responseText.trim() == "sucesso") {
                alert("Cama atualizada com sucesso!");
                window.location.href = "listar_cama.php";
            } else {
                alert(xhr.responseText);
            }

        }

    };

    let url = "update_cama.php?id_cama=" + encodeURIComponent(idcama) +
        "&id_quarto=" + encodeURIComponent(idquarto) +
        "&id_carac=" + encodeURIComponent(idcarac) +
        "&status=" + encodeURIComponent(status);

    xhr.open("GET", url, true);
    xhr.send();

}

</script>

</body>
</html>

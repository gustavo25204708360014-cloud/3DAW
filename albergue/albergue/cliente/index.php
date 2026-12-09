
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
    <title>Document</title>
</head>
<body>

<h1>Albergue</h1>

<h2>Quartos disponíveis</h2>

<?php
if (mysqli_num_rows($resultado) > 0) {

    while ($quarto = mysqli_fetch_assoc($resultado)) {
?>

    <hr>

    <h3>Quarto <?php echo $quarto['identificacao']; ?></h3>

    <p>Andar: <?php echo $quarto['andar']; ?></p>

    <p>Quantidade de vagas: <?php echo $quarto['quantidade_vagas']; ?></p>

    <p>
        Banheiro:
        <?php echo $quarto['banheiro'] == 1 ? "Sim" : "Não"; ?>
    </p>

    <p>Valor da diária: R$ <?php echo $quarto['valor_diaria']; ?></p>

    <a href="reservar.php?id=<?php echo $quarto['id_quarto']; ?>">
        Ver vagas e reservar
    </a>

    <br><br>

<?php
    }

} else {
    echo "Nenhum quarto cadastrado.";
}
?>


    
</body>
</html>
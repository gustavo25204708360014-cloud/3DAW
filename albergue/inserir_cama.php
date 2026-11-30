<?php
include("includes/conexao.php");

if($_SERVER["REQUEST_METHOD"] == 'GET'){

    $id_cama = $_GET['id_cama'];
    $id_quarto = $_GET['id_quarto'];
    $id_carac = $_GET['id_carac'];
    $status = $_GET['status'];

    $sql_inseriri_cama = "Insert into cama(`id_cama`, `id_quarto`, `id_carac`, `status`) values (`$id_cama`, `$id_quarto`, `$id_carac`, `$status`)";
    if(mysqli_query($con, $sql_inseriri_cama)){
        echo"inserido com sucesso";
    }
    else{
        echo"erro no envio";
    }
}


?>
<?php
include("includes/conexao.php");

if($_SERVER["REQUEST_METHOD"] == 'GET'){

    $id_cama = $_GET['id_cama'];

    $delete_cama = "DELETE FROM cama WHERE id_cama = '$id_cama'";

    if(mysqli_query($con, $delete_cama)){
        echo "Cama excluída com sucesso";
    }
    else{
        echo "Não foi possível excluir a cama";
    }

}
?>
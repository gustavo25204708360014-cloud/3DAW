<?php
include("includes/conexao.php");

if($_SERVER["REQUEST_METHOD"] == 'GET'){

        $id_cama = $_GET['id_cama'];
    
        $id_quarto = $_GET['id_quarto'];
        $id_carac = $_GET['id_carac'];
        $status = $_GET['status'];

        $update_cama = "UPDATE (`id_quarto`, `id_carac`, `status` ) from cama  set `id_cama` = $id_cama";
        if(mysqli_query($con, $update_cama)){
            echo"update executado com sucesso";
        }
        else{
            echo"não foi possivel atualizar";
        }

    }
?>
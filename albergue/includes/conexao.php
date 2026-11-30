<?php

$server = "localhost";
$host = "root";
$senha = "";
$banco = "albergue";

if(mysqli_connect($server, $host, $senha, $banco)){
    echo"conectado com sucesso";
}else{
    echo"erro na conexao";
}


?>
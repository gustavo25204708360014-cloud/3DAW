<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['id_nivel'] != 1) {
    die("Acesso permitido somente para administradores.");
}
?>
<?php
// Funções pequenas para evitar repetir verificações básicas.

function mensagem($texto) {
    echo $texto;
}

function usuario_eh_admin() {
    return isset($_SESSION['id_nivel']) && $_SESSION['id_nivel'] == 1;
}
?>
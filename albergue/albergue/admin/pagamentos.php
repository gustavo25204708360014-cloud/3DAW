<?php
include "../verificar_admin.php";
include "../conexao.php";

$sql = "SELECT p.*, r.id_usuario FROM pagamentos p
        INNER JOIN reservas r ON r.id_reserva = p.id_reserva
        ORDER BY p.id_pagamento DESC";
$resultado = mysqli_query($conexao, $sql);

while ($pagamento = mysqli_fetch_assoc($resultado)) {
    echo "Pagamento #" . $pagamento['id_pagamento'] .
         " - Reserva #" . $pagamento['id_reserva'] .
         " - Valor: R$ " . number_format($pagamento['valor'], 2, ',', '.') .
         " - Forma: " . htmlspecialchars($pagamento['forma_pagamento']) .
         " - Situação: " . htmlspecialchars($pagamento['status']) .
         " - Código: " . htmlspecialchars($pagamento['codigo_transacao'] ?? '') . "<br>";
}
?>
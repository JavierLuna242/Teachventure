<?php
include("../config/db.php");

$sql = "SELECT p.id, c.nombre, p.fecha
        FROM pedidos p
        JOIN clientes c ON p.cliente_id = c.id";

$result = $conn->query($sql);

echo "<h2>Pedidos</h2>";

while($row = $result->fetch_assoc()) {
    echo "<div class='card'>
        Pedido #{$row['id']}<br>
        Cliente: {$row['nombre']}<br>
        Fecha: {$row['fecha']}
    </div>";
}
?>

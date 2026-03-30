<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

$sql = "SELECT p.nombre, p.precio, p.stock, c.nombre AS categoria
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id";

$result = $conn->query($sql);

if (!$result) {
    die("Error en la consulta: " . $conn->error);
}

if ($result->num_rows == 0) {
    echo "<div class='card'>No hay productos registrados</div>";
} else {
    echo "<h2>Productos</h2>";

    while($row = $result->fetch_assoc()) {
        echo "<div class='card'>
            <b>{$row['nombre']}</b><br>
            Categoría: {$row['categoria']}<br>
            Precio: {$row['precio']}<br>
            Stock: {$row['stock']}
        </div>";
    }
}
?>

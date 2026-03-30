<?php
include("../config/db.php");

$sql = "SELECT * FROM productos WHERE stock < 5";
$result = $conn->query($sql);

echo "<h2>Stock Bajo</h2>";

while($row = $result->fetch_assoc()) {
    echo "<div class='card'>
        {$row['nombre']} - Stock: {$row['stock']}
    </div>";
}
?>

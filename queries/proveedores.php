<?php
include("../config/db.php");

$sql = "SELECT * FROM proveedores WHERE estado='activo'";
$result = $conn->query($sql);

echo "<h2>Proveedores activos</h2>";

while($row = $result->fetch_assoc()) {
    echo "<div class='card'>
            {$row['nombre']} ({$row['estado']})
          </div>";
}
?>

<?php
include("../config/db.php");

$sql = "SELECT * FROM clientes";
$result = $conn->query($sql);

echo "<h2>Clientes registrados</h2>";

while($row = $result->fetch_assoc()) {
    echo "<div class='card'>
            {$row['nombre']} - {$row['email']}
          </div>";
}
?>

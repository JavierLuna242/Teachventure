<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<h2>Panel Admin</h2>

<div class="card">
    <h3>Resumen del sistema</h3>

<?php
// total productos
$res1 = $conn->query("SELECT COUNT(*) as total FROM productos");
$p = $res1->fetch_assoc();

// total clientes
$res2 = $conn->query("SELECT COUNT(*) as total FROM clientes");
$c = $res2->fetch_assoc();

// total proveedores activos
$res3 = $conn->query("SELECT COUNT(*) as total FROM proveedores WHERE estado='activo'");
$pr = $res3->fetch_assoc();

echo "<p>Productos: {$p['total']}</p>";
echo "<p>Clientes: {$c['total']}</p>";
echo "<p>Proveedores activos: {$pr['total']}</p>";
?>
</div>

<div class="card">
    <h3>Inscripciones recientes</h3>

<?php
$res = $conn->query("SELECT * FROM inscripciones ORDER BY id DESC LIMIT 5");

while($row = $res->fetch_assoc()) {
    echo "<p>{$row['nombre']} - {$row['evento']}</p>";
}
?>
</div>

<?php include("../includes/footer.php"); ?>

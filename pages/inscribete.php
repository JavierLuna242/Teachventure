<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<h2>Inscríbete</h2>

<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="email" name="email" placeholder="Correo" required>

    <select name="evento">
        <option>Curso PHP</option>
        <option>Conferencia Tecnología</option>
    </select>

    <button type="submit">Inscribirse</button>
</form>

<?php
if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $evento = $_POST['evento'];

    $sql = "INSERT INTO inscripciones(nombre,email,evento)
            VALUES('$nombre','$email','$evento')";

    if ($conn->query($sql)) {
        echo "<div class='card'>Inscripción exitosa</div>";
    } else {
        echo "<div class='card'>Error</div>";
    }
}
?>

<?php include("../includes/footer.php"); ?>

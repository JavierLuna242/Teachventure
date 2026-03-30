<?php
$host = "localhost";
$user = "root";
$pass = "94259255";
$db = "teachventure";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>

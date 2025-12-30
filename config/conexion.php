<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "control_gimnasios"; // nombre de la base que creamos

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>

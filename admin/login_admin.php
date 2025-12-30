<?php
session_start();
include("../config/conexion.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["usuario"]);
    $password = trim($_POST["password_hash"]);
    $password_sha = hash('sha256', $password);

    $sql = "SELECT * FROM admin_global WHERE email='$email' AND password_hash='$password_sha'";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $admin = $resultado->fetch_assoc();
        $_SESSION["admin"] = $admin["nombre"]; // 🔥 cambio importante
        header("Location: dashboard_admin.php");
        exit();
    } else {
        echo "<script>alert('Correo o contraseña incorrectos');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Administrador</title>
<link rel="stylesheet" href="estiloss.css">
</head>
<body>
<h2>Panel del Administrador</h2>
<form method="post">
    <input type="text" name="usuario" placeholder="Correo" required>
    <input type="password" name="password_hash" placeholder="Contraseña" required>
    <button type="submit">Ingresar</button>
</form>
</body>
</html>

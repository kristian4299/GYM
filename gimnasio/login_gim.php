<?php
session_start();
include("../config/conexion.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $password_sha = hash('sha256', $password);

    $sql = "SELECT * FROM gimnasios WHERE email='$email' AND password_hash='$password_sha'";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $gim = $resultado->fetch_assoc();
        $_SESSION["gimnasio_id"] = $gim["id"];
        $_SESSION["gimnasio_nombre"] = $gim["nombre"];
        header("Location: dashboard_gim.php");
        exit();
    } else {
        $error = "Correo o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Gimnasio</title>
<link rel="stylesheet" href="estilosos.css">
</head>
<body>

<div class="login-container">
    <h2>Accede a tu Gimnasio</h2>
    <form method="post">
        <input type="email" name="email" placeholder="Correo del gimnasio" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
    </form>
    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
</div>

</body>
</html>

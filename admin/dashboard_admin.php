<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login_admin.php");
    exit();
}
include("../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["usuario"]; // este campo del formulario representa el correo del gimnasio
    $clave = $_POST["clave"];
    $direccion = $_POST["direccion"];
    $telefono = $_POST["telefono"];

    // encriptamos la contraseña con SHA-256
    $password_hash = hash('sha256', $clave);

    $sql = "INSERT INTO gimnasios (nombre, email, password_hash, direccion, telefono)
            VALUES ('$nombre', '$email', '$password_hash', '$direccion', '$telefono')";
    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Administración</title>
<link rel="stylesheet" href="estilo_gym.css">
</head>
<body>
<h2>Bienvenido, <?php echo $_SESSION["admin"]; ?></h2>
<h3>Registrar un nuevo gimnasio</h3>

<form method="post">
    <input type="text" name="nombre" placeholder="Nombre del gimnasio" required><br>
    <input type="email" name="usuario" placeholder="Correo del gimnasio" required><br>
    <input type="password" name="clave" placeholder="Contraseña" required><br>
    <input type="text" name="direccion" placeholder="Dirección"><br>
    <input type="text" name="telefono" placeholder="Teléfono"><br>
    <button type="submit">Registrar Gimnasio</button>
</form>

<h3>Gimnasios registrados</h3>
<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Acciones</th></tr>
<?php
$result = $conn->query("SELECT * FROM gimnasios");
while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nombre']}</td>
        <td>{$row['email']}</td>
        <td>{$row['telefono']}</td>
        <td><a href='eliminar_gim.php?id={$row['id']}'>Eliminar</a></td>
    </tr>";
}
?>
</table>
</body>
</html>

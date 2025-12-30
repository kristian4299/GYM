<?php
include("config/conexion.php");

// Si viene post (envío del cliente)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dni = trim($_POST["dni"]);
    $gimnasio_id = intval($_POST["gimnasio_id"] ?? 1); // podés poner fijo o dinámico

    if (!empty($dni)) {
        $conn->query("INSERT INTO solicitudes_qr (gimnasio_id, dni) VALUES ('$gimnasio_id', '$dni')");
        echo "<h2 style='font-family:Poppins;color:lime;'>✅ Solicitud enviada</h2>
              <p>Esperá unos segundos, tu acceso se está verificando...</p>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Acceso rápido GYMCONTROL</title>
<link rel="stylesheet" href="acceso_qr.css">
</head>
<body>
<h1>🏋️ Ingreso QR</h1>
<form method="POST">
  <input type="hidden" name="gimnasio_id" value="1">
  <input type="number" name="dni" placeholder="Ingresá tu DNI" required><br>
  <button type="submit">Confirmar</button>
</form>
</body>
</html>

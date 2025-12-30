<?php
session_start();
if (!isset($_SESSION["gimnasio_id"])) {
    header("Location: login_gim.php");
    exit();
}

include("../config/conexion.php");

$mensaje = "";

// --- OBTENER DATOS DEL CLIENTE ---
if (!isset($_GET['id'])) {
    header("Location: dashboard_gim.php");
    exit();
}

$cliente_id = intval($_GET['id']);
$gimnasio_id = $_SESSION["gimnasio_id"];

// Traer datos actuales
$sql = "SELECT * FROM clientes WHERE id='$cliente_id' AND gimnasio_id='$gimnasio_id'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("⚠️ Cliente no encontrado.");
}

$cliente = $result->fetch_assoc();

// --- ACTUALIZAR DATOS ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar_cliente'])) {
    $nombre = trim($_POST["nombre"]);
    $telefono = trim($_POST["telefono"]);
    $tipo_membresia = $_POST["tipo_membresia"];
    $metodo_pago = $_POST["metodo_pago"];
    $fecha_pago = $_POST["fecha_pago"];
    $comentario_actividad = trim($_POST["comentario_actividad"] ?? "");

    // Calcular vencimiento automáticamente
    if ($tipo_membresia == "24_horas") {
        $fecha_vencimiento = date("Y-m-d", strtotime("+1 day", strtotime($fecha_pago)));
    } else {
        $fecha_vencimiento = date("Y-m-d", strtotime("+30 days", strtotime($fecha_pago)));
    }

    // Subida de nueva foto si se selecciona
    $foto = $cliente['foto'];
    if (!empty($_FILES["foto"]["name"])) {
        $carpetaDestino = "../img/";
        if (!is_dir($carpetaDestino)) mkdir($carpetaDestino, 0777, true);

        $nombreArchivo = time() . "_" . basename($_FILES["foto"]["name"]);
        $rutaDestino = $carpetaDestino . $nombreArchivo;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $rutaDestino)) {
            $foto = "img/" . $nombreArchivo;
        } else {
            $mensaje = "⚠️ Error al subir la imagen.";
        }
    }

    // Actualizar cliente
    $sql_update = "UPDATE clientes SET 
        nombre_completo='$nombre',
        telefono='$telefono',
        tipo_membresia='$tipo_membresia',
        metodo_pago='$metodo_pago',
        fecha_pago='$fecha_pago',
        fecha_vencimiento='$fecha_vencimiento',
        comentario_actividad='$comentario_actividad',
        foto='$foto'
        WHERE id='$cliente_id' AND gimnasio_id='$gimnasio_id'";

    if ($conn->query($sql_update)) {
        // ✅ Redirigir de nuevo al panel para ver el cambio actualizado
        header("Location: dashboard_gim.php");
        exit();
    } else {
        $mensaje = "❌ Error al actualizar cliente: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Cliente</title>
<link rel="stylesheet" href="editarr.css">
</head>
<body>
<h2>Editar Cliente: <?php echo htmlspecialchars($cliente['nombre_completo']); ?></h2>
<a href="dashboard_gim.php"><button>Volver al Panel</button></a>
<hr>

<p style="color:green;"><?php echo $mensaje; ?></p>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="actualizar_cliente" value="1">

    <label>Nombre completo:</label><br>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre_completo']); ?>" required><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono']); ?>"><br>

    <label>Tipo de membresía:</label><br>
    <select name="tipo_membresia" required>
        <option value="mensual" <?php if($cliente['tipo_membresia']=="mensual") echo "selected"; ?>>Mensual</option>
        <option value="24_horas" <?php if($cliente['tipo_membresia']=="24_horas") echo "selected"; ?>>24 Horas</option>
    </select><br>

    <label>Método de pago:</label><br>
    <select name="metodo_pago" required>
        <option value="efectivo" <?php if($cliente['metodo_pago']=="efectivo") echo "selected"; ?>>Efectivo</option>
        <option value="transferencia" <?php if($cliente['metodo_pago']=="transferencia") echo "selected"; ?>>Transferencia</option>
    </select><br>

    <label>Fecha de pago:</label><br>
    <input type="date" name="fecha_pago" value="<?php echo $cliente['fecha_pago'] ?? date('Y-m-d'); ?>" required><br>

    <label>Actividad en el gimnasio:</label><br>
    <textarea name="comentario_actividad" rows="2"><?php echo htmlspecialchars($cliente['comentario_actividad']); ?></textarea><br>

    <label>Foto:</label><br>
    <?php if($cliente['foto'] != "") echo "<img src='../{$cliente['foto']}' width='80'><br>"; ?>
    <input type="file" name="foto" accept="image/*"><br><br>

    <button type="submit">Actualizar Cliente</button>
</form>

</body>
</html>

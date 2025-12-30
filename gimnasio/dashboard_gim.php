<?php
session_start();

// 🔒 Protección
if (!isset($_SESSION["gimnasio_id"])) {
    header("Location: login_gim.php");
    exit();
}

include("../config/conexion.php");

$mensaje = "";

// --- CERRAR SESIÓN ---
if (isset($_GET['cerrar_sesion'])) {
    session_unset();
    session_destroy();
    header("Location: login_gim.php");
    exit();
}

// --- REGISTRAR NUEVO CLIENTE ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar_cliente'])) {

    $gimnasio_id = $_SESSION["gimnasio_id"];
    $nombre = trim($_POST["nombre"]);
    $telefono = trim($_POST["telefono"]);
    $dni = trim($_POST["dni"]);
    $tipo_membresia = $_POST["tipo_membresia"] ?? "mensual";
    $metodo_pago = $_POST["metodo_pago"] ?? "efectivo";
    $fecha_pago = $_POST["fecha_pago"] ?? date("Y-m-d");
    $comentario_actividad = trim($_POST["comentario_actividad"] ?? "");

    if ($tipo_membresia == "24_horas") {
        $fecha_vencimiento = date("Y-m-d", strtotime("+1 day", strtotime($fecha_pago)));
    } else {
        $fecha_vencimiento = date("Y-m-d", strtotime("+30 days", strtotime($fecha_pago)));
    }

    $check = $conn->query("SELECT * FROM clientes WHERE dni='$dni' AND gimnasio_id='$gimnasio_id'");
    if ($check->num_rows > 0) {
        $mensaje = "⚠️ Este DNI ya está registrado.";
    } else {
        $foto = "";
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

        $sql = "INSERT INTO clientes 
        (gimnasio_id, nombre_completo, telefono, dni, foto, tipo_membresia, metodo_pago, fecha_pago, fecha_vencimiento, comentario_actividad)
        VALUES
        ('$gimnasio_id', '$nombre', '$telefono', '$dni', '$foto', '$tipo_membresia', '$metodo_pago', '$fecha_pago', '$fecha_vencimiento', '$comentario_actividad')";

        if ($conn->query($sql)) {
            $mensaje = "✅ Cliente registrado correctamente.";
        } else {
            $mensaje = "❌ Error al registrar cliente: " . $conn->error;
        }
    }
}

// --- ELIMINAR CLIENTE ---
if (isset($_GET['eliminar_id'])) {
    $id = $_GET['eliminar_id'];
    $conn->query("DELETE FROM clientes WHERE id='$id' AND gimnasio_id=" . $_SESSION["gimnasio_id"]);
    header("Location: dashboard_gim.php");
    exit();
}

// --- RENOVAR ---
if (isset($_GET['renovar_id'])) {
    $id = $_GET['renovar_id']; 
    $cliente = $conn->query("SELECT * FROM clientes WHERE id='$id' AND gimnasio_id=" . $_SESSION["gimnasio_id"])->fetch_assoc();
    if ($cliente) {
        $nueva_fecha_venc = ($cliente['tipo_membresia'] == "24_horas") ? date("Y-m-d", strtotime("+1 day")) : date("Y-m-d", strtotime("+30 days"));
        $conn->query("UPDATE clientes SET fecha_vencimiento='$nueva_fecha_venc' WHERE id='$id'");
        header("Location: dashboard_gim.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel del Gimnasio</title>
<link rel="stylesheet" href="dashboard_galacticosoS.css">
</head>
<body>
<header>
    <h2>Bienvenido <?php echo $_SESSION["gimnasio_nombre"]; ?></h2>
    <div class="top-buttons">
        <a href="http://localhost/gimcontrol/cliente/acceso.php"><button>📋 Clientes</button></a>
        <button id="btnNuevoCliente">➕ Nuevo Cliente</button>
        <a href="?cerrar_sesion=1"><button class="logout">🔒 Cerrar Sesión</button></a>
    </div>
</header>

<?php if (!empty($mensaje)) echo "<p class='mensaje'>$mensaje</p>"; ?>

<h2>Clientes registrados</h2>
<div class="tabla-container">
<table>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Teléfono</th>
    <th>DNI</th>
    <th>Foto</th>
    <th>Membresía</th>
    <th>Pago</th>
    <th>Vencimiento</th>
    <th>Actividad</th>
    <th>Último ingreso</th>
    <th>Acciones</th>
</tr>
<?php
$result = $conn->query("SELECT * FROM clientes WHERE gimnasio_id = " . $_SESSION["gimnasio_id"]);
$hoy = date("Y-m-d");

while ($row = $result->fetch_assoc()) {
    $vencido = ($row['fecha_vencimiento'] < $hoy);
    $sql_ultimo = "SELECT fecha_hora FROM accesos WHERE cliente_id={$row['id']} AND gimnasio_id={$_SESSION['gimnasio_id']} ORDER BY fecha_hora DESC LIMIT 1";
    $res_ultimo = $conn->query($sql_ultimo);
    $ultimo_ingreso = ($res_ultimo && $res_ultimo->num_rows > 0) ? $res_ultimo->fetch_assoc()['fecha_hora'] : 'Sin registros';

    echo "<tr" . ($vencido ? " class='vencido'" : "") . ">
        <td>{$row['id']}</td>
        <td>{$row['nombre_completo']}</td>
        <td>{$row['telefono']}</td>
        <td>{$row['dni']}</td>
        <td>";
        if ($row['foto'] != "") echo "<img src='../{$row['foto']}' width='50'>";
    echo "</td>
        <td>{$row['tipo_membresia']}</td>
        <td>{$row['fecha_pago']}</td>
        <td>{$row['fecha_vencimiento']}" . ($vencido ? " ⚠️" : "") . "</td>
        <td>{$row['comentario_actividad']}</td>
        <td>{$ultimo_ingreso}</td>
        <td>
            <a href='editar_cliente.php?id={$row['id']}'><button>✏️</button></a>
            <a href='?eliminar_id={$row['id']}' onclick='return confirm(\"¿Eliminar cliente?\")'><button>🗑️</button></a>";
            if ($vencido) echo " <a href='?renovar_id={$row['id']}'><button>♻️</button></a>";
    echo "</td>
    </tr>";
}
?>
</table>
</div>

<!-- 💥 MODAL NUEVO CLIENTE -->
<div id="modalNuevoCliente" class="modal">
    <div class="modal-content">
        <span id="cerrarModal">&times;</span>
        <h3>Registrar nuevo cliente</h3>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="registrar_cliente" value="1">
            <input type="text" name="nombre" placeholder="Nombre completo" required><br>
            <input type="text" name="telefono" placeholder="Teléfono"><br>
            <input type="text" name="dni" placeholder="DNI" required><br>
            <input type="file" name="foto" accept="image/*"><br>
            <label>Tipo de membresía:</label>
            <select name="tipo_membresia">
                <option value="mensual">Mensual</option>
                <option value="24_horas">24 Horas</option>
            </select><br>
            <label>Método de pago:</label>
            <select name="metodo_pago">
                <option value="efectivo">Efectivo</option>
                <option value="transferencia">Transferencia</option>
            </select><br>
            <label>Fecha de pago:</label>
            <input type="date" name="fecha_pago" value="<?php echo date('Y-m-d'); ?>"><br>
            <textarea name="comentario_actividad" placeholder="Ej: musculación, crossfit..." rows="2"></textarea><br>
            <button type="submit" class="guardar">Guardar</button>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById("modalNuevoCliente");
const btn = document.getElementById("btnNuevoCliente");
const span = document.getElementById("cerrarModal");

btn.onclick = () => modal.style.display = "flex";
span.onclick = () => modal.style.display = "none";
window.onclick = (e) => { if (e.target == modal) modal.style.display = "none"; };
</script>
</body>
</html>

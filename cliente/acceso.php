<?php
session_start();
include("../config/conexion.php");

$mensaje = "";
$color = "";
$cliente = null;
$sonido = "";
$ultimo_ingreso = null;

if (!isset($_SESSION["gimnasio_id"])) {
    header("Location: ../gimnasio/login_gim.php");
    exit();
}

$gimnasio_id = $_SESSION["gimnasio_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dni = trim($_POST["dni"]);
    $sql = "SELECT * FROM clientes WHERE dni='$dni' AND gimnasio_id='$gimnasio_id'";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $cliente = $resultado->fetch_assoc();
        $fecha_registro = new DateTime($cliente["fecha_registro"]);
        $hoy = new DateTime();
        $dias_activos = ($cliente["tipo_membresia"] == "24_horas") ? 1 : 30;

        $fecha_vencimiento = !empty($cliente["fecha_vencimiento"])
            ? new DateTime($cliente["fecha_vencimiento"])
            : (clone $fecha_registro)->modify("+$dias_activos days");

        $dias_restantes = ($hoy <= $fecha_vencimiento) ? $hoy->diff($fecha_vencimiento)->days : 0;
        $acceso_permitido = $hoy <= $fecha_vencimiento;

        if ($acceso_permitido) {
            $mensaje = "✅ ACCESO CONFIRMADO";
            $color = "green";
            $sonido = "../sonidos/acceso_permitido.mp3";
            $cliente_id = $cliente['id'];
            $conn->query("INSERT INTO accesos (cliente_id, gimnasio_id, fecha_hora) VALUES ('$cliente_id', '$gimnasio_id', NOW())");
        } else {
            $mensaje = "❌ ACCESO DENEGADO - Membresía vencida";
            $color = "red";
            $sonido = "../sonidos/acceso_denegado.mp3";
        }
    } else {
        $mensaje = "⚠️ Cliente no encontrado";
        $color = "orange";
        $sonido = "../sonidos/acceso_denegado.mp3";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Control de Acceso - Gimnasio</title>
<link rel="stylesheet" href="accesoo.css">
</head>
<body>

<a href="http://localhost/gimcontrol/gimnasio/dashboard_gim.php">
  <button class="btn-volver">REGISTRO</button>
</a>

<h1>Hola Bienvenido</h1>

<form method="post">
    <label>Ingrese su DNI:</label><br>
    <input type="text" name="dni" placeholder="DNI del cliente" required><br>
    <button type="submit">Verificar</button>
</form>

<?php if ($mensaje && $cliente): ?>
<div id="modal" class="modal show">
    <div class="modal-content" style="border-color: <?php echo $color; ?>;">
        <h2 style="color: <?php echo $color; ?>;"><?php echo $mensaje; ?></h2>
        <img src="../<?php echo !empty($cliente['foto']) && file_exists("../".$cliente['foto']) ? htmlspecialchars($cliente['foto']) : 'img/default.png'; ?>" class="foto-modal" alt="Foto del cliente">
        <div class="datos-modal">
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($cliente['nombre_completo']); ?></p>
            <p><strong>DNI:</strong> <?php echo htmlspecialchars($cliente['dni']); ?></p>
            <p><strong>Membresía:</strong> <?php echo htmlspecialchars($cliente['tipo_membresia']); ?></p>
            <p><strong>Fecha de registro:</strong> <?php echo htmlspecialchars($cliente['fecha_registro']); ?></p>
            <p><strong>Vence el:</strong> <?php echo $fecha_vencimiento->format('Y-m-d'); ?></p>
            <p><strong>Días restantes:</strong> <?php echo $dias_restantes; ?> día(s)</p>
        </div>
        <p id="contador">6</p>
    </div>
    <audio autoplay>
        <source src="<?php echo $sonido; ?>" type="audio/mpeg">
    </audio>
</div>
<script>
let contador = 6;
const texto = document.getElementById("contador");
const modal = document.getElementById("modal");

const intervalo = setInterval(() => {
    contador--;
    texto.textContent = contador;
    if (contador <= 0) {
        clearInterval(intervalo);
        modal.classList.remove("show");
    }
}, 1000);
</script>

<?php elseif ($mensaje): ?>
<div id="modal" class="modal show">
    <div class="modal-content" style="border-color: <?php echo $color; ?>;">
        <h2 style="color: <?php echo $color; ?>;"><?php echo $mensaje; ?></h2>
        <p id="contador">6</p>
    </div>
    <audio autoplay>
        <source src="<?php echo $sonido; ?>" type="audio/mpeg">
    </audio>
</div>
<script>
let contador = 6;
const texto = document.getElementById("contador");
const modal = document.getElementById("modal");

const intervalo = setInterval(() => {
    contador--;
    texto.textContent = contador;
    if (contador <= 0) {
        clearInterval(intervalo);
        modal.classList.remove("show");
    }
}, 1000);
</script>
<?php endif; ?>

<script>
async function revisarQR() {
  const res = await fetch('verificar_qr.php');
  const data = await res.text();
  if (data.trim() !== "") {
    document.getElementById("resultado").innerHTML = data;
  }
}
setInterval(revisarQR, 3000);
</script>

<div id="resultado"></div>


</body>
</html>

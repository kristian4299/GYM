<?php
session_start();
include("../config/conexion.php");

// Verificamos si el usuario está logueado
if (!isset($_SESSION["admin"])) {
    header("Location: login_admin.php");
    exit();
}

// Verificamos que venga el ID del gimnasio
if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);

    // Primero eliminamos los clientes e ingresos asociados al gimnasio (por las relaciones)
    $conn->query("DELETE FROM ingresos WHERE gimnasio_id = $id");
    $conn->query("DELETE FROM clientes WHERE gimnasio_id = $id");

    // Ahora eliminamos el gimnasio
    $sql = "DELETE FROM gimnasios WHERE id = $id";

    if ($conn->query($sql)) {
        // Redirigimos de nuevo al panel con un mensaje de éxito
        header("Location: dashboard_admin.php?mensaje=eliminado");
        exit();
    } else {
        echo "Error al eliminar el gimnasio: " . $conn->error;
    }
} else {
    echo "ID no especificado.";
}
?>

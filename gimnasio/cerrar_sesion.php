<?php
session_start();
$_SESSION = array();
session_destroy();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="2;url=gimnasio/login_gim.php">
  <title>Cerrando sesión...</title>
  <style>
    body {
      background-color: #0d1117;
      color: #fff;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      flex-direction: column;
    }
    .mensaje {
      background: #1f6feb;
      padding: 20px 30px;
      border-radius: 12px;
      box-shadow: 0 0 10px #1f6feb;
      font-size: 18px;
    }
  </style>
</head>
<body>
  <div class="mensaje">
    🔒 Cerrando sesión... <br>
    Serás redirigido al inicio en unos segundos.
  </div>
</body>
</html>

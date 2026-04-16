<?php
session_start();
//Prueba
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Bienvenido <?php echo $_SESSION['usuario']; ?></h2>

<a href="registro.php">Registrar Visitante</a><br>
<a href="salida.php">Registrar Salida</a><br>
<a href="consultas.php">Ver Consultas</a><br>
<a href="logout.php">Cerrar sesión</a>

</body>
</html>
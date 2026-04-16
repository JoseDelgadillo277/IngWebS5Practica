<?php
include("conexion.php");

// Activar errores (útil en desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Validar que llegue el ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ Error: ID de visita no válido");
}

$id = $_GET['id'];

// Verificar que la visita exista y no tenga salida aún
$sqlCheck = "SELECT * FROM visita 
             WHERE id_visita = '$id' AND hora_salida IS NULL";

$result = $conn->query($sqlCheck);

if ($result->num_rows == 0) {
    die("⚠️ Esta visita ya tiene salida o no existe");
}

// Actualizar salida
$sql = "UPDATE visita 
        SET hora_salida = CURTIME()
        WHERE id_visita = '$id'";

if ($conn->query($sql)) {
    echo "<h2>✅ Salida registrada correctamente</h2>";
} else {
    echo "❌ Error: " . $conn->error;
}
?>

<br>

<!-- BOTONES -->
<a href="salida.php" style="padding:10px; background:green; color:white; text-decoration:none;">
    Registrar otra salida
</a>

<br><br>

<a href="dashboard.php" style="padding:10px; background:#333; color:white; text-decoration:none;">
    ⬅ Volver al menú principal
</a>
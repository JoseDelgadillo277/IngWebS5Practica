<?php
session_start();
include("conexion.php");

// Activar errores (útil en desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Validar que llegue el ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = 'ID de visita no válido';
    header("Location: salida.php");
    exit();
}

$id = $_GET['id'];

// Verificar que la visita exista y no tenga salida aún
$sqlCheck = "SELECT * FROM visita 
             WHERE id_visita = '$id' AND hora_salida IS NULL";

$result = $conn->query($sqlCheck);

if ($result->num_rows == 0) {
    $_SESSION['error'] = 'Esta visita ya tiene salida o no existe';
    header("Location: salida.php");
    exit();
}

// Actualizar salida
$sql = "UPDATE visita 
        SET hora_salida = CURTIME()
        WHERE id_visita = '$id'";

if ($conn->query($sql)) {
    $_SESSION['mensaje'] = 'Salida registrada correctamente';
    header("Location: salida.php");
    exit();
} else {
    $_SESSION['error'] = 'Error al registrar salida: ' . $conn->error;
    header("Location: salida.php");
    exit();
}
?>
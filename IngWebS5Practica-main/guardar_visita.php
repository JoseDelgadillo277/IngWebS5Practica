<?php
session_start();
include("conexion.php");

// Activar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

$nombre = trim($_POST['nombre']);
$dni = trim($_POST['dni']);
$telefono = trim($_POST['telefono']);
$visitado = trim($_POST['visitado']);
$despacho = $_POST['despacho'];

// VALIDACIONES BACKEND

// Nombre obligatorio y solo letras
if (empty($nombre) || !preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/", $nombre)) {
    die("Error: Nombre inválido");
}

// DNI exactamente 8 números
if (!preg_match("/^[0-9]{8}$/", $dni)) {
    die("Error: DNI debe tener 8 números");
}

// Teléfono opcional pero si existe debe ser numérico
if (!empty($telefono) && !preg_match("/^[0-9]+$/", $telefono)) {
    die("Error: Teléfono inválido");
}

// Verificar si ya existe persona
$sqlBuscar = "SELECT id_persona FROM persona WHERE dni='$dni'";
$result = $conn->query($sqlBuscar);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $id_persona = $row['id_persona'];
} else {
    // Insertar persona
    $sqlPersona = "INSERT INTO persona (nombre_completo, dni, telefono)
                   VALUES ('$nombre', '$dni', '$telefono')";
    $conn->query($sqlPersona);
    $id_persona = $conn->insert_id;
}

// Registrar visita
$sql = "INSERT INTO visita 
        (id_persona, id_despacho, persona_visitada, fecha, hora_entrada)
        VALUES 
        ('$id_persona','$despacho','$visitado', CURDATE(), CURTIME())";

if ($conn->query($sql)) {
    $_SESSION['mensaje'] = 'Entrada registrada correctamente';
    header("Location: registro.php");
    exit();
} else {
    $_SESSION['error'] = 'Error al registrar: ' . $conn->error;
    header("Location: registro.php");
    exit();
}

// Teléfono opcional pero si existe debe ser 9 números
if (!empty($telefono) && !preg_match("/^[0-9]{9}$/", $telefono)) {
    die("Error: Teléfono debe tener exactamente 9 números");
}
?>
<?php
session_start();
include("conexion.php");

// Insertar usuarios permitidos si no existen
$usuarios_permitidos = [
    ['EileneCarhuapoma', '1234'],
    ['KatherynHuaman', '1234'],
    ['JoseDelgadillo', '1234'],
    ['profesorweb', '1234']
];

foreach ($usuarios_permitidos as $user) {
    $conn->query("INSERT IGNORE INTO usuario (nombre_usuario, contraseña) VALUES ('" . $conn->real_escape_string($user[0]) . "', '" . $conn->real_escape_string($user[1]) . "')");
}

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Verificar si el usuario está en la lista permitida
$usuarios_validos = array_column($usuarios_permitidos, 0);
if (!in_array($usuario, $usuarios_validos)) {
    echo "Usuario no autorizado.";
    exit();
}

$sql = "SELECT * FROM usuario 
        WHERE nombre_usuario='" . $conn->real_escape_string($usuario) . "' AND contraseña='" . $conn->real_escape_string($password) . "'";

$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    $_SESSION['usuario'] = $usuario;
    header("Location: dashboard.php");
} else {
    echo "Usuario o contraseña incorrectos";
}
?>
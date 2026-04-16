<?php
include("conexion.php");

$nombre = $_GET['nombre'] ?? '';

if ($nombre) {
    $sql = "SELECT dni, telefono FROM persona WHERE nombre_completo = '" . $conn->real_escape_string($nombre) . "' LIMIT 1";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}
?>
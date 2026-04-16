<?php
$conn = new mysqli("localhost", "root", "", "control_visitantes");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
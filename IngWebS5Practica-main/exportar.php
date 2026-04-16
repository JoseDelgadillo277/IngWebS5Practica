<?php
include("conexion.php");

// Construir query con filtros
$sql = "SELECT * FROM vista_visitas WHERE 1=1";
if(isset($_GET['fecha']) && !empty($_GET['fecha'])){
    $sql .= " AND fecha = '" . $conn->real_escape_string($_GET['fecha']) . "'";
}
if(isset($_GET['visitante']) && !empty($_GET['visitante'])){
    $sql .= " AND visitante LIKE '%" . $conn->real_escape_string($_GET['visitante']) . "%'";
}
if(isset($_GET['despacho']) && !empty($_GET['despacho'])){
    $sql .= " AND id_despacho = " . (int)$_GET['despacho'];
}
$result = $conn->query($sql);

// Exportar a CSV con separador punto y coma para compatibilidad con Excel
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="visitas.csv"');

// Agregar BOM para UTF-8
echo "\xEF\xBB\xBF";

// Crear archivo de salida
$output = fopen('php://output', 'w');

// Escribir encabezados
fputcsv($output, array('Visitante', 'DNI', 'Despacho', 'Persona Visitada', 'Fecha', 'Hora Ingreso', 'Hora Salida', 'Tiempo Permanencia'), ';');

// Escribir datos
while($row = $result->fetch_assoc()){
    fputcsv($output, array(
        $row['visitante'],
        $row['dni'],
        $row['despacho'],
        $row['persona_visitada'],
        $row['fecha'],
        $row['hora_entrada'],
        $row['hora_salida'],
        $row['tiempo_permanencia'] ?? "En curso"
    ), ';');
}

fclose($output);
?>
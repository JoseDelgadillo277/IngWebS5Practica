<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrar Salida</title>

    <style>
        body {
            font-family: Arial;
        }

        table {
            border-collapse: collapse;
            width: 60%;
        }

        th, td {
            padding: 10px;
            border: 1px solid black;
            text-align: center;
        }

        a.boton {
            padding: 6px 10px;
            background: green;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .volver {
            display: inline-block;
            margin-top: 20px;
            padding: 10px;
            background: #333;
            color: white;
            text-decoration: none;
        }
    </style>

</head>
<body>

<h2>Registrar Salida</h2>

<table>
<tr>
    <th>Nombre Completo</th>
    <th>Hora Entrada</th>
    <th>Acción</th>
</tr>

<?php
$sql = "SELECT v.id_visita, p.nombre_completo, v.hora_entrada
        FROM visita v
        JOIN persona p ON v.id_persona = p.id_persona
        WHERE v.hora_salida IS NULL";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
?>
<tr>
    <td><?php echo $row['nombre_completo']; ?></td>
    <td><?php echo $row['hora_entrada']; ?></td>
    <td>
        <a class="boton" href="guardar_salida.php?id=<?php echo $row['id_visita']; ?>">
            Registrar Salida
        </a>
    </td>
</tr>
<?php } ?>

</table>

<!-- BOTÓN VOLVER -->
<br>
<a class="volver" href="dashboard.php">⬅ Volver al menú principal</a>

</body>
</html>
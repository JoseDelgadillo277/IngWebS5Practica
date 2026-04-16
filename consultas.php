<?php
include("conexion.php");

$sql = "SELECT * FROM vista_visitas";
$result = $conn->query($sql);
?>

<h2>Consultas de Visitas</h2>

<table border="1">
<tr>
    <th>Visitante</th>
    <th>DNI</th>
    <th>Despacho</th>
    <th>Visitó a</th>
    <th>Fecha</th>
    <th>Tiempo de Permanencia</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['visitante']; ?></td>
    <td><?php echo $row['dni']; ?></td>
    <td><?php echo $row['despacho']; ?></td>
    <td><?php echo $row['persona_visitada']; ?></td>
    <td><?php echo $row['fecha']; ?></td>
    <td>
        <?php 
        echo $row['tiempo_permanencia'] ?? "En curso"; 
        ?>
    </td>
</tr>
<?php } ?>
</table>
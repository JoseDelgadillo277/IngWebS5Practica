<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include("conexion.php");
include("header.php");

// Mostrar mensajes
if (isset($_SESSION['mensaje'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $_SESSION['mensaje'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    unset($_SESSION['mensaje']);
}
if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $_SESSION['error'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    unset($_SESSION['error']);
}

$sql = "SELECT v.id_visita, p.nombre_completo, v.hora_entrada
        FROM visita v
        JOIN persona p ON v.id_persona = p.id_persona
        WHERE v.hora_salida IS NULL";
$result = $conn->query($sql);
?>

<div class="card">
    <div class="card-header bg-warning text-white">
        <h4 class="card-title mb-0">Registrar Salida</h4>
    </div>
    <div class="card-body">
        <p class="mb-3">Selecciona el visitante para registrar su salida:</p>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Hora Entrada</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()){ ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nombre_completo']); ?></td>
                        <td><?php echo htmlspecialchars($row['hora_entrada']); ?></td>
                        <td>
                            <a href="guardar_salida.php?id=<?php echo $row['id_visita']; ?>" class="btn btn-success btn-sm">
                                <i class="bi bi-check-circle"></i> Registrar Salida
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <a href="dashboard.php" class="btn btn-secondary mt-3">
            <i class="bi bi-arrow-left"></i> Volver al Dashboard
        </a>
    </div>
</div>

<?php include("footer.php"); ?>
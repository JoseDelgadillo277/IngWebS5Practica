<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include("conexion.php");
include("header.php");

// Query para despachos
$sql_despachos = "SELECT id_despacho, nombre FROM despacho";
$result_despachos = $conn->query($sql_despachos);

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
?>

<div class="card">
    <div class="card-header bg-info text-white">
        <h4 class="card-title mb-0">Consultas de Visitas</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="consultas.php" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" class="form-control" id="fecha" name="fecha" value="<?php echo $_GET['fecha'] ?? ''; ?>">
                </div>
                <div class="col-md-4">
                    <label for="visitante" class="form-label">Visitante</label>
                    <input type="text" class="form-control" id="visitante" name="visitante" value="<?php echo $_GET['visitante'] ?? ''; ?>">
                </div>
                <div class="col-md-4">
                    <label for="despacho" class="form-label">Despacho</label>
                    <select class="form-select" id="despacho" name="despacho">
                        <option value="">Todos</option>
                        <?php while($desp = $result_despachos->fetch_assoc()){ ?>
                            <option value="<?php echo $desp['id_despacho']; ?>" <?php if(isset($_GET['despacho']) && $_GET['despacho'] == $desp['id_despacho']) echo 'selected'; ?>><?php echo $desp['nombre']; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Filtrar</button>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Visitante</th>
                        <th>DNI</th>
                        <th>Despacho</th>
                        <th>Visitó a</th>
                        <th>Fecha</th>
                        <th>Hora Ingreso</th>
                        <th>Hora Salida</th>
                        <th>Tiempo de Permanencia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()){ ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['visitante']); ?></td>
                        <td><?php echo htmlspecialchars($row['dni']); ?></td>
                        <td><?php echo htmlspecialchars($row['despacho']); ?></td>
                        <td><?php echo htmlspecialchars($row['persona_visitada']); ?></td>
                        <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                        <td><?php echo htmlspecialchars($row['hora_entrada']); ?></td>
                        <td><?php echo htmlspecialchars($row['hora_salida']); ?></td>
                        <td><?php echo htmlspecialchars($row['tiempo_permanencia'] ?? "En curso"); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="exportar.php?<?php echo http_build_query($_GET); ?>" class="btn btn-success" target="_blank">
            <i class="bi bi-download"></i> Exportar a CSV
        </a>
    </div>
</div>

<?php include("footer.php"); ?>
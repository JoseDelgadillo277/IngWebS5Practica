<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include("conexion.php");
include("header.php");

// Consultas para reportes
// 1. Visitas por día
$sql_dia = "SELECT fecha, COUNT(*) as total FROM vista_visitas GROUP BY fecha ORDER BY fecha DESC";
$result_dia = $conn->query($sql_dia);

// 2. Visitas por despacho
$sql_despacho = "SELECT despacho, COUNT(*) as total FROM vista_visitas GROUP BY despacho ORDER BY total DESC";
$result_despacho = $conn->query($sql_despacho);

// 3. Tiempo promedio de permanencia (calcular en minutos si posible)
$sql_promedio = "SELECT AVG(TIMESTAMPDIFF(MINUTE, CONCAT(fecha, ' ', hora_entrada), CONCAT(fecha, ' ', hora_salida))) as promedio_minutos FROM visita WHERE hora_salida IS NOT NULL";
$result_promedio = $conn->query($sql_promedio);
$promedio = $result_promedio->fetch_assoc()['promedio_minutos'] ?? 0;

// 4. Historial de visita (últimas 10)
$sql_historial = "SELECT * FROM vista_visitas ORDER BY fecha DESC, hora_entrada DESC LIMIT 10";
$result_historial = $conn->query($sql_historial);
?>

<div class="container mt-4">
    <h1 class="mb-4">Reportes de Visitas</h1>

    <div class="row justify-content-center">
        <!-- Visitas por día -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5>Visitas por Día</h5>
                </div>
                <div class="card-body d-flex align-items-center">
                    <canvas id="chartDia" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Visitas por despacho -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <h5>Visitas por Despacho</h5>
                </div>
                <div class="card-body d-flex align-items-center">
                    <canvas id="chartDespacho" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <!-- Tiempo promedio -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card h-100">
                <div class="card-header bg-warning text-white">
                    <h5>Tiempo Promedio de Permanencia</h5>
                </div>
                <div class="card-body text-center d-flex align-items-center justify-content-center">
                    <div>
                        <h2 class="text-primary"><?php echo round($promedio, 2); ?> minutos</h2>
                        <p>Basado en visitas completadas</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historial de visitas -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card h-100">
                <div class="card-header bg-info text-white">
                    <h5>Historial de Visitas (Últimas 10)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Visitante</th>
                                    <th>Fecha</th>
                                    <th>Hora Ingreso</th>
                                    <th>Hora Salida</th>
                                    <th>Tiempo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $result_historial->fetch_assoc()){ ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['visitante']); ?></td>
                                    <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                                    <td><?php echo htmlspecialchars($row['hora_entrada']); ?></td>
                                    <td><?php echo htmlspecialchars($row['hora_salida'] ?? 'En curso'); ?></td>
                                    <td><?php echo htmlspecialchars($row['tiempo_permanencia'] ?? 'En curso'); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Gráfico de visitas por día
const ctxDia = document.getElementById('chartDia').getContext('2d');
new Chart(ctxDia, {
    type: 'bar',
    data: {
        labels: [<?php $labels = []; while($row = $result_dia->fetch_assoc()){ $labels[] = "'".$row['fecha']."'"; echo "'".$row['fecha']."',"; } $result_dia->data_seek(0); ?>],
        datasets: [{
            label: 'Visitas',
            data: [<?php while($row = $result_dia->fetch_assoc()){ echo $row['total'].","; } ?>],
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Gráfico de visitas por despacho
const ctxDespacho = document.getElementById('chartDespacho').getContext('2d');
new Chart(ctxDespacho, {
    type: 'pie',
    data: {
        labels: [<?php $labels_d = []; while($row = $result_despacho->fetch_assoc()){ $labels_d[] = "'".$row['despacho']."'"; echo "'".$row['despacho']."',"; } $result_despacho->data_seek(0); ?>],
        datasets: [{
            data: [<?php while($row = $result_despacho->fetch_assoc()){ echo $row['total'].","; } ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.5)',
                'rgba(54, 162, 235, 0.5)',
                'rgba(255, 205, 86, 0.5)',
                'rgba(75, 192, 192, 0.5)',
                'rgba(153, 102, 255, 0.5)'
            ]
        }]
    }
});
</script>

<?php include("footer.php"); ?>
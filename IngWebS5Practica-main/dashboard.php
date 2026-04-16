<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include("header.php");
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0">Dashboard - Control de Visitantes</h4>
            </div>
            <div class="card-body">
                <p class="lead">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>. Selecciona una opción:</p>
                <div class="row justify-content-center">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="registro.php" class="btn btn-primary btn-lg w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <i class="bi bi-person-plus fs-1 mb-2"></i><br>
                                Registrar Visitante
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="salida.php" class="btn btn-success btn-lg w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <i class="bi bi-box-arrow-right fs-1 mb-2"></i><br>
                                Registrar Salida
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="consultas.php" class="btn btn-info btn-lg w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <i class="bi bi-search fs-1 mb-2"></i><br>
                                Ver Consultas
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="reportes.php" class="btn btn-warning btn-lg w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <i class="bi bi-bar-chart fs-1 mb-2"></i><br>
                                Ver Reportes
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
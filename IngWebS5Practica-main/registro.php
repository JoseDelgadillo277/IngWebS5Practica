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

// Insertar nuevos despachos si no existen
$conn->query("INSERT IGNORE INTO despacho (id_despacho, nombre) VALUES 
(4,'Docentes'), (5,'Alumnos')");

$sql_despachos = "SELECT * FROM despacho";
$result_despachos = $conn->query($sql_despachos);

// Obtener nombres para datalist
$sql_nombres = "SELECT DISTINCT nombre_completo FROM persona ORDER BY nombre_completo";
$result_nombres = $conn->query($sql_nombres);
?>

<div class="card">
    <div class="card-header bg-success text-white">
        <h4 class="card-title mb-0">Registrar Visitante</h4>
    </div>
    <div class="card-body">
        <form name="formVisita" action="guardar_visita.php" method="POST" id="registroForm">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nombre" class="form-label">Nombre Completo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre completo" list="nombres" required>
                    <datalist id="nombres">
                        <?php while($row = $result_nombres->fetch_assoc()){ ?>
                            <option value="<?php echo htmlspecialchars($row['nombre_completo']); ?>">
                        <?php } ?>
                    </datalist>
                </div>
                <div class="col-md-6">
                    <label for="dni" class="form-label">DNI</label>
                    <input type="text" class="form-control" id="dni" name="dni" placeholder="DNI (8 dígitos)" maxlength="8" required>
                </div>
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Teléfono (9 dígitos)" maxlength="9">
                </div>
                <div class="col-md-6">
                    <label for="visitado" class="form-label">Persona Visitada</label>
                    <input type="text" class="form-control" id="visitado" name="visitado" placeholder="Persona visitada" required>
                </div>
                <div class="col-md-6">
                    <label for="despacho" class="form-label">Despacho</label>
                    <select class="form-select" id="despacho" name="despacho" required>
                        <?php while($row = $result_despachos->fetch_assoc()){ ?>
                            <option value="<?php echo $row['id_despacho']; ?>"><?php echo $row['nombre']; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-success mt-3">
                <i class="bi bi-check-circle"></i> Registrar Entrada
            </button>
            <a href="dashboard.php" class="btn btn-secondary mt-3 ms-2">
                <i class="bi bi-arrow-left"></i> Volver al Dashboard
            </a>
        </form>
    </div>
</div>

<script>
// Validación personalizada
document.getElementById('registroForm').addEventListener('submit', function(e) {
    const nombre = document.getElementById('nombre').value;
    const dni = document.getElementById('dni').value;
    const telefono = document.getElementById('telefono').value;

    // Nombre solo letras
    const regexNombre = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/;
    if (!regexNombre.test(nombre)) {
        alert("El nombre solo debe contener letras");
        e.preventDefault();
        return;
    }

    // DNI 8 números
    const regexDni = /^[0-9]{8}$/;
    if (!regexDni.test(dni)) {
        alert("El DNI debe tener exactamente 8 números");
        e.preventDefault();
        return;
    }

    // Teléfono 9 números si no vacío
    if (telefono && !/^[0-9]{9}$/.test(telefono)) {
        alert("El teléfono debe tener exactamente 9 números");
        e.preventDefault();
        return;
    }
});

// Autocompletar datos al ingresar nombre
document.getElementById('nombre').addEventListener('blur', function() {
    const nombre = this.value;
    if (nombre.trim()) {
        fetch('buscar_persona.php?nombre=' + encodeURIComponent(nombre))
            .then(response => response.json())
            .then(data => {
                if (data.dni) {
                    document.getElementById('dni').value = data.dni;
                    document.getElementById('telefono').value = data.telefono || '';
                    alert('Datos autocompletados para el visitante existente.');
                }
            })
            .catch(error => console.error('Error:', error));
    }
});
</script>

<?php include("footer.php"); ?>
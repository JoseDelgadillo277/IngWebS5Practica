<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrar Visitante</title>

    <style>
        body {
            font-family: Arial;
        }

        input, select {
            padding: 10px;
            margin: 8px 0;
        }

        .input-grande {
            width: 300px;
        }

        .input-normal {
            width: 200px;
        }
    </style>

    <script>
    function validarFormulario() {
        let nombre = document.forms["formVisita"]["nombre"].value;
        let dni = document.forms["formVisita"]["dni"].value;
        let telefono = document.forms["formVisita"]["telefono"].value;

        // Nombre solo letras
        let regexNombre = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/;
        if (!regexNombre.test(nombre)) {
            alert("El nombre solo debe contener letras");
            return false;
        }

        // DNI 8 números
        let regexDni = /^[0-9]{8}$/;
        if (!regexDni.test(dni)) {
            alert("El DNI debe tener exactamente 8 números");
            return false;
        }

        // Teléfono 9 números
        if (telefono !== "") {
            let regexTelefono = /^[0-9]{9}$/;
            if (!regexTelefono.test(telefono)) {
                alert("El teléfono debe tener exactamente 9 números");
                return false;
            }
        }

        return true;
    }
    </script>

</head>
<body>

<h2>Registrar Visitante</h2>

<form name="formVisita" action="guardar_visita.php" method="POST" onsubmit="return validarFormulario()">

    <!-- NOMBRE MÁS GRANDE -->
    <input type="text" name="nombre" class="input-grande" placeholder="Nombre completo" required><br>

    <!-- DNI -->
    <input type="text" name="dni" class="input-normal" placeholder="DNI (8 dígitos)" maxlength="8" required><br>

    <!-- TELÉFONO -->
    <input type="text" name="telefono" class="input-normal" placeholder="Teléfono (9 dígitos)"><br>

    <!-- PERSONA VISITADA -->
    <input type="text" name="visitado" class="input-grande" placeholder="Persona visitada" required><br>

    <!-- DESPACHO -->
    <select name="despacho" class="input-normal" required>
        <?php
        // Insertar nuevos despachos si no existen
        $conn->query("INSERT IGNORE INTO despacho (id_despacho, nombre) VALUES 
        (4,'Docentes'), (5,'Alumnos')");

        $sql = "SELECT * FROM despacho";
        $result = $conn->query($sql);

        while($row = $result->fetch_assoc()){
            echo "<option value='".$row['id_despacho']."'>".$row['nombre']."</option>";
        }
        ?>
    </select><br><br>

    <button type="submit">Registrar Entrada</button>

</form>

</body>
</html>
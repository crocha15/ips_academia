<?php

include("conexion.php");

$cedulaP = intval($_GET['cedula_paciente']);

$sql = "SELECT * FROM pacientes WHERE cedula = $cedulaP";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '
                                                        
            < class="col-6 mb-3">
                <label class="form-label">Nombre Paciente:</label>
                <input type="text" class="form-control" placeholder="Nombre de la enfermedad..." name="nombre" value="' . $row['nombre'] . '" readonly required>
            <
            <input type="hidden" id="fk_paciente" name="fk_paciente" value="' . $row['id'] . '">
            ';
    }
} else {
    echo "No hay PACIENTES registrados";
}

<?php

include ("conexion.php");

$consulta = $_POST['consulta_texto'];
$id_doctor  = intval($_POST['id_doctor']);
$id_paciente = intval($_POST['id_paciente']);
$id_enfermedad  = intval($_POST['id_enfermedad']);

$sql = "INSERT INTO historial_medico (consulta, doctores_id, pacientes_id, enfermedades_id) VALUES ('$consulta', '$id_doctor', '$id_paciente', '$id_enfermedad')";

if ($conexion->query($sql) === TRUE){
    header("location: index.php#consultas");
}else{
    echo "Error: ".$sql."<br>".$conexion->error;
}

$conexion->close();
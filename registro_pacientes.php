<?php

include ("conexion.php");

$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$contacto = $_POST['contacto'];

$sql = "INSERT INTO pacientes (nombre, cedula, contacto) VALUES ('$nombre', '$cedula','$contacto')";

if ($conexion->query($sql) === TRUE){
    header("location: index.php#pacientes");
}else{
    echo "Error: ".$sql."<br>".$conexion->error;
}

$conexion->close();
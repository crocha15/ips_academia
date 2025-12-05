<?php

include ("conexion.php");

$nombre = $_POST['nombre'];

$sql = "INSERT INTO enfermedades (nombre) VALUES ('$nombre')";

if ($conexion->query($sql) === TRUE){
    header("location: index.php#enfermedades");
}else{
    echo "Error: ".$sql."<br>".$conexion->error;
}

$conexion->close();
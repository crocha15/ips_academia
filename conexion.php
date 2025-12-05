<?php

$conexion = new mysqli("localhost", "root", "", "ips_academia");

if ($conexion->connect_error){
    die("Conexion fallida: " . $conexion->connect_error);
} else {
    //echo "conexion exitosa";
}


<?php

$server = "localhost";
$user = "root";
$pass = "";
$db = "tutorias";

$conexion = new mysqli($server, $user, $pass, $db, 3307);

if ($conexion->connect_errno){
    die("Conexión fállida" . $conexion->connect_errno);
}else{
    //echo "conectado";
}
?>
<?php
session_start();
include("conexion.php");

if (isset($_POST['id_sesion']) && isset($_POST['accion'])) {
    $id_sesion = $_POST['id_sesion'];
    $accion = $_POST['accion'];

    
    if ($accion == "aceptar" || $accion == "rechazar") {
       
        $estado = ($accion == "aceptar") ? "Aceptada" : "Rechazada";

        
        $sql = "UPDATE sesiones SET estado = ? WHERE id_sesion = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $estado, $id_sesion);

        if ($stmt->execute()) {
            echo "Solicitud procesada correctamente"; 
        } else {
            echo "Error al procesar la solicitud";
        }
    } else {
        echo "Acción no válida";
    }
} else {
    echo "Datos incompletos";
}
?>

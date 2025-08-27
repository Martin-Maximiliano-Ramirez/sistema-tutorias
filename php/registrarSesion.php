<?php
session_start();
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar si el usuario está autenticado
    if (!isset($_SESSION['matricula'])) {
        echo "<p style='color: red;'>Debes iniciar sesión para solicitar una tutoría.</p>";
        exit;
    }

    // Recuperar el id_tutorado de la sesión y los datos del formulario
    $id_tutorado = $_SESSION['matricula']; 
    $id_tutor = $_POST['id_tutor'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $duracion = $_POST['duracion'];
    $titulo = $_POST['titulo']; 
    $tema = $_POST['tema'];
    $estado = "Pendiente"; // Estado inicial de la tutoría

    
    if (empty($id_tutor) || empty($fecha) || empty($hora) || empty($duracion) || empty($titulo) || empty($tema)) {
        echo "<p style='color: red;'>Por favor completa todos los campos requeridos.</p>";
        exit;
    }

   
    $sql = "INSERT INTO sesiones (id_tutorado, id_tutor, fecha, hora, duracion, titulo, tema, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        echo "<p style='color: red;'>Error al preparar la consulta: " . $conexion->error . "</p>";
        exit;
    }

   
    $stmt->bind_param(
        "ssssssss", 
        $id_tutorado, 
        $id_tutor, 
        $fecha, 
        $hora, 
        $duracion, 
        $titulo, 
        $tema, 
        $estado
    );

    if ($stmt->execute()) {
        $_SESSION['registro_exitoso'] = "La solicitud ha sido enviada correctamente, espera la respuesta del tutor.";
    
        
            header("Location: dashboard.php");
        
    
        exit();
    }

    $stmt->close();
    $conexion->close();
}
?>

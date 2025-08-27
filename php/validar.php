<?php
$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];
session_start();

include("conexion.php");

// Evitar inyección SQL usando consultas preparadas
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ? AND contrasena = ?");
$stmt->bind_param("ss", $correo, $contrasena);
$stmt->execute();
$resultado = $stmt->get_result();
$filas = $resultado->num_rows;

if ($filas > 0) {
    // Obtener los datos del usuario
    $usuario = $resultado->fetch_assoc();

    // Almacenar datos del usuario en la sesión
    $_SESSION['correo'] = $usuario['correo'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['apellido_p'] = $usuario['apellido_p'];
    $_SESSION['apellido_m'] = $usuario['apellido_m'];
    $_SESSION['carrera'] = $usuario['carrera'];
    $_SESSION['semestre'] = $usuario['semestre'];
    $_SESSION['telefono'] = $usuario['telefono'];
    $_SESSION['direccion'] = $usuario['direccion'];
    $_SESSION['id_tipo'] = $usuario['id_tipo'];
    $_SESSION['matricula'] = $usuario['matricula'];
    $_SESSION['foto'] = $usuario['foto'];
    $_SESSION['contrasena'] = $usuario['contrasena'];

    if ($usuario['id_tipo'] == 'Tutor') {
        $stmtTutor = $conexion->prepare("SELECT bio, materia, horario FROM tutores WHERE id_tutor = ?");
        $stmtTutor->bind_param("s", $usuario['matricula']);
        $stmtTutor->execute();
        $resultadoTutor = $stmtTutor->get_result();

        if ($resultadoTutor->num_rows > 0) {
            $datosTutor = $resultadoTutor->fetch_assoc();
            $_SESSION['bio'] = $datosTutor['bio'];
            $_SESSION['materia'] = $datosTutor['materia'];
            $_SESSION['horario'] = $datosTutor['horario'];
        }
        $stmtTutor->close();
    }

    
    if (strtolower($usuario['id_tipo']) == 'estudiante') {
        header("Location: dashboard.php");  
    } else if (strtolower($usuario['id_tipo']) == 'tutor') {
        header("Location: tutor_dashboard.php");  
    }
} else {
    // Credenciales incorrectas
    $_SESSION['error'] = "⚠️ Credenciales incorrectas. Intenta nuevamente.";
    header("Location: ../login.php");
    exit();
}

// Liberar recursos
$stmt->close();
mysqli_close($conexion);
?>

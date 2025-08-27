<?php
include("conexion.php"); 
session_start(); 

// Procesar datos del formulario
$imagen = mysqli_real_escape_string($conexion, file_get_contents($_FILES['imagen']['tmp_name']));
$nombre = $_POST['nombre'];
$apellidoP = $_POST['apellido_paterno'];
$apellidoM = $_POST['apellido_materno'];
$matricula = $_POST['matricula'];
$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];
$carrera = $_POST['carrera'];
$semestre = $_POST['semestre'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$tipoU = $_POST['tipo_usuario'];

// Datos específicos de tutor
$bio = isset($_POST['descripcion']) ? $_POST['descripcion'] : null;
$materia = isset($_POST['materia']) ? $_POST['materia'] : null;
$horario = isset($_POST['horario']) ? $_POST['horario'] : null;

// Insertar en usuarios
$query = "INSERT INTO usuarios (matricula, foto, nombre, apellido_p, apellido_m, correo, contrasena, carrera,
                               semestre, telefono, direccion, id_tipo)
          VALUES ('$matricula', '$imagen', '$nombre', '$apellidoP', '$apellidoM', '$correo', '$contrasena', '$carrera',
                  '$semestre', '$telefono', '$direccion', '$tipoU')";

$resultado = $conexion->query($query);

if ($resultado) {
    if ($tipoU == 'Tutor') {
        $queryTutor = "UPDATE tutores SET bio = '$bio', materia = '$materia', horario = '$horario'
                       WHERE id_tutor = '$matricula'";
        $resultadoTutor = $conexion->query($queryTutor);

        if (!$resultadoTutor) {
            echo "Error al insertar datos en tutor: " . $conexion->error;
        }
    }

    // ✅ Guardar mensaje de éxito en sesión
    $_SESSION['registro_exitoso'] = "Registro completado correctamente 🎉";

    // Redirigir al index
    header("Location: ../index.php");
    exit();
} else {
    echo "Error en el registro: " . $conexion->error;
}

$conexion->close();
?>

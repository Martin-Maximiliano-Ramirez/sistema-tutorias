<?php
session_start();
include("conexion.php"); 
if (isset($_SESSION['matricula'])) {
   
    $matricula = $_SESSION['matricula'];
    
    $queryUsuario = "SELECT * FROM `usuarios` WHERE `matricula` = '$matricula'";
    $resultUsuario = $conexion->query($queryUsuario);

    if ($resultUsuario->num_rows > 0) {
        $usuario = $resultUsuario->fetch_assoc();

      
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['apellido_p'] = $usuario['apellido_p'];
        $_SESSION['apellido_m'] = $usuario['apellido_m'];
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['carrera'] = $usuario['carrera'];
        $_SESSION['semestre'] = $usuario['semestre'];
        $_SESSION['telefono'] = $usuario['telefono'];
        $_SESSION['direccion'] = $usuario['direccion'];

        // Consulta para obtener datos de tutores
        $queryTutor = "SELECT * FROM `tutores` WHERE `id_tutor` = '$matricula'";
        $resultTutor = $conexion->query($queryTutor);

        if ($resultTutor->num_rows > 0) {
            $tutor = $resultTutor->fetch_assoc();

            // Guarda los datos en la sesión
            $_SESSION['bio'] = $tutor['bio'];
            $_SESSION['materia'] = $tutor['materia'];
            $_SESSION['horario'] = $tutor['horario'];
        } else {
            $_SESSION['bio'] = "Sin descripción.";
            $_SESSION['materia'] = "No asignadas.";
            $_SESSION['horario'] = "unknown";
        }
    } else {
        echo "Usuario no encontrado.";
        exit();
    }
} else {

    $_SESSION['nombre'] = "Invitado";
    $_SESSION['apellido_p'] = "";
    $_SESSION['apellido_m'] = "";
    $_SESSION['correo'] = "Invitado";
    $_SESSION['carrera'] = "";
    $_SESSION['semestre'] = "";
    $_SESSION['telefono'] = "";
    $_SESSION['direccion'] = "";
    $_SESSION['bio'] = "Sin descripción.";
    $_SESSION['materia'] = "No asignadas.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .profile-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-right: 20px;
        }
        .profile-name {
            font-size: 24px;
            margin: 0;
        }
        .profile-username {
            color: #666;
            margin: 5px 0;
        }
        .profile-bio {
            margin-bottom: 20px;
        }
        .profile-info {
            margin-bottom: 20px;
        }
        .profile-info p {
            margin: 5px 0;
        }

        .tutor {
            margin-bottom: 20px;
        }
        .tutor p {
            margin: 5px 0;
            text-align: justify;
        }


        .profile-actions {
            display: flex;
            justify-content: space-between;
            text-decoration: none;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
            text-decoration: none;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <div class="profile-header">
            <?php
            echo '<img src="mostrar_foto.php" alt="Avatar de usuario" class="profile-avatar">';
            ?>
            
            <div>
                <h1 class="profile-name">
                <?php
                    echo $_SESSION['nombre'] . " " . $_SESSION['apellido_p'] . " " . $_SESSION['apellido_m'];
                ?>
                </h1>
                <p class="profile-username">
                <?php
                    echo $_SESSION['correo'];
                ?>
                </p>
            </div>
        </div>
        <div class="profile-bio">
            <h2>Información académica</h2>
            <p>
            <?php
                echo "👤 Carrera: " . $_SESSION['carrera'] . "<br>";
                echo "*️⃣ Semestre: " . $_SESSION['semestre'] . "<br>";
                echo "#️⃣ Matricula: " . $_SESSION['matricula'];
            ?>
            </p>
        </div>

        <div class = "tutor">
            <h2>Servicios de tutoría</h2>
            <p>
            <?php
                echo "<strong>Descripción:</strong>" . "<br>" . $_SESSION['bio'] . "<br><br>" ;
                $materias = $_SESSION['materia'];
                $materiasArray = explode(", ", $materias);
                echo "<strong>📚 Materias:</strong><br>";
                echo "<ul>";
                foreach ($materiasArray as $materia) {
                    echo "<li>" . htmlspecialchars($materia) . "</li>";  
                }
                echo "</ul>"; 
                
                $horarios = $_SESSION['horario'];
                $horariosArray = explode("\n", $horarios);

                echo "<strong>⌚ Horario:</strong><br>";
                echo "<ul>"; 
                foreach ($horariosArray as $horario) {
                echo "<li>" . htmlspecialchars($horario) . "</li>"; 
                }
                echo "</ul>";
                
        
            ?>
            </p>
        </div>

        <div class="profile-info">
            <h2>Información de contacto</h2>
            <p>
            <?php
                echo "📧 Email: " . $_SESSION['correo'] . "<br>";
                echo "📞 Teléfono: " . $_SESSION['telefono'] . "<br>";
                echo "📍 Dirección: " . $_SESSION['direccion'];
            ?>
            </p>
        </div>

        <div class="profile-actions">
            <a href="editarT.php" class="btn btn-secondary">Editar perfil</a>
            <a href = "dashboard.php" class="btn btn-primary">Inicio</a>
        </div>
    </div>
</body>
</html>

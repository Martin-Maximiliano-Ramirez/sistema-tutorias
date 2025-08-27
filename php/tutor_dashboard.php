<?php
session_start();
include("conexion.php"); 
if (!$conexion) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
}


if (isset($_SESSION['matricula'])) {
    $matricula = $_SESSION['matricula'];
} else {
    die("No has iniciado sesión. Por favor, inicia sesión primero.");
}

$sql = "SELECT 
            u.matricula,
            u.nombre, 
            u.apellido_p,
            u.apellido_m,
            s.id_sesion,
            s.id_tutorado,
            s.duracion,
            s.id_tutor, 
            s.hora,
            s.tema,
            s.estado,
            s.fecha,
            s.titulo
        FROM usuarios u
        INNER JOIN sesiones s ON u.matricula = s.id_tutorado
        WHERE s.id_tutor = ?";


$stmt = $conexion->prepare($sql);
if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$stmt->bind_param("s", $matricula);

if (!$stmt->execute()) {
    die("Error en la ejecución de la consulta: " . $stmt->error);
}

$result = $stmt->get_result();
if (!$result) {
    die("Error al obtener los resultados: " . $stmt->error);
}

?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Principal - Sistema de Gestión de Tutorías</title>
    <style>
        /* Estilos generales */
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f0f4f8;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        /* Estilos del perfil de usuario */
        .user-profile {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .user-info {
            display: flex;
            align-items: center;
        }
        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-right: 15px;
        }
        .user-name {
            font-size: 1.2em;
            font-weight: bold;
            margin: 0;
        }
        .user-role {
            color: #666;
            margin: 0;
        }
        .user-actions a {
            background-color: #f0f0f0;
            border: none;
            padding: 10px;
            margin-left: 10px;
            border-radius: 5px;
            cursor: pointer;
            position: relative;
            text-decoration: none;
        }
        /* Estilos del menú principal */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .menu-item {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s;
        }
        .menu-item:hover {
            transform: translateY(-5px);
        }
        .menu-item h2 {
            margin-top: 0;
            font-size: 1.2em;
            color: #2c3e50;
        }
        .menu-item p {
            margin-bottom: 0;
            color: #666;
        }
        /* Estilos de próximas tutorías */
        .upcoming-tutorials {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .upcoming-tutorials h2 {
            margin-top: 0;
            color: #2c3e50;
        }
        .tutorial-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .tutorial-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        .tutorial-info h3 {
            margin: 0;
            font-size: 1em;
        }
        .tutorial-info p {
            margin: 5px 0 0;
            color: #666;
            font-size: 0.9em;
        }
        .tutorial-time {
            text-align: right;
        }
        .tutorial-time p {
            margin: 0;
        }
        .tutorial-time .time {
            font-weight: bold;
        }

        .tooltip {
            display: none;
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #333;
            color: #fff;
            padding: 5px;
            border-radius: 5px;
            font-size: 14px;
            white-space: nowrap;
        }

        .configuracion:hover .tooltip {
            display: block;
        }

        .logout:hover .tooltip{
            display: block;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .user-profile {
                flex-direction: column;
                text-align: center;
            }
            .user-info {
                margin-bottom: 15px;
            }
            .user-actions {
                margin-top: 15px;
            }
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="user-profile">
            <div class="user-info">
                <?php
                echo '<img src="mostrar_foto.php" alt="Avatar de eusuario" class=user-avatar>';
                ?>
                
                <div>
                    <h1 class="user-name">
                        <?php
                        if (isset($_SESSION['correo'])){
                            echo $_SESSION['nombre'];
                            echo " ";
                            echo $_SESSION['apellido_p'];
                            echo " ";
                            echo $_SESSION['apellido_m'];
                        }else{
                            echo "Invitado";
                        }
                        ?>
                    </h1>
                    <p class="user-role">
                        <?php
                        if (isset($_SESSION['correo'])){
                            echo $_SESSION['id_tipo'];
                        }else{
                            echo "Invitado";
                        }
                        ?>
                    </p>
                </div>
            </div>
            <div class="user-actions">
                <a href="profileT.php" class= "configuracion">👤<span class= "tooltip"> Mi perfil</span></a>
                <a href="../login.php" class= "logout">🚪<span class= "tooltip"> Cerrar sesión</span></a>
            </div>
        </div>

        <div class="menu-grid">
            <a href="solicitudes.php" class="menu-item">
                <h2>📅 Mis Tutorías</h2>
                <p>Ver y gestionar tus tutorías</p>
            </a>
            <a href="rendimiento.php" class="menu-item">
                <h2>📊 Mi rendimiento</h2>
                <p>Consulta tu rendimiento como asesor</p>
            </a>
            <a href="cat.php" class="menu-item">
                <h2>👥 Tutores</h2>
                <p>Buscar y contactar tutores</p>
            </a>
            <a href="#" class="menu-item">
                <h2>💬 Mensajes</h2>
                <p>Ver tus mensajes</p>
            </a>
        </div>

        <div class="upcoming-tutorials">
    <h2>Próximas Tutorías</h2>
    <?php
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row['estado'] === 'Aceptada') {
                echo '<div class="tutorial-item">';
                echo '    <div class="tutorial-info">';
                echo '        <h3>' . htmlspecialchars($row['titulo']) . '</h3>'; // Título de la tutoría
                echo '        <p>' . htmlspecialchars('Estudiante: ' .$row['nombre']) . ' ' . htmlspecialchars($row['apellido_p']) . ' ' . htmlspecialchars($row['apellido_m']) . '</p>'; // Nombre del tutor
                echo '    </div>';
                echo '    <div class="tutorial-time">';
                echo '        <p class="time">' . htmlspecialchars($row['fecha']) .  '<br></p>' . htmlspecialchars($row['hora']); // Fecha de la tutoría
                echo '    </div>';
                echo '</div>';
            }
        }
    } else {
        echo '<p>No tienes tutorías programadas.</p>';
    }
    ?>
</body>
</html>
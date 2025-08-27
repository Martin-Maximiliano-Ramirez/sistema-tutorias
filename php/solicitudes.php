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


if ($result->num_rows == 0) {
    header("Location: sesion.html");
    
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes de Tutorías</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .solicitudes {
            display: grid;
            gap: 20px;
        }
        .solicitud {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            background-color: #f9f9f9;
        }
        .solicitud h2 {
            margin-top: 0;
            color: #2c3e50;
        }
        .solicitud p {
            margin: 5px 0;
        }
        .acciones {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .btn-aceptar {
            background-color: #2ecc71;
            color: white;
        }
        .btn-aceptar:hover {
            background-color: #27ae60;
        }
        .btn-rechazar {
            background-color: #e74c3c;
            color: white;
        }
        .btn-rechazar:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Solicitudes de Tutorías</h1>

        
        <?php if (isset($_GET['mensaje'])): ?>
            <p style="color: green; text-align: center;"><?php echo htmlspecialchars($_GET['mensaje']); ?></p>
        <?php endif; ?>

        <div class="solicitudes">
            <?php
            while ($row = $result->fetch_assoc()) {
                echo '<div class="solicitud" id="solicitud-' . htmlspecialchars($row['id_sesion']) . '">';
                echo '<h2>' . htmlspecialchars($row['titulo']) . '</h2>';
                echo '<p><strong>Estudiante:</strong> ' . htmlspecialchars($row['nombre']) . ' ' . htmlspecialchars($row['apellido_p']) . ' ' . htmlspecialchars($row['apellido_m']) . '</p>';
                echo '<p><strong>Fecha solicitada:</strong> ' . htmlspecialchars($row['fecha']) . '</p>';
                echo '<p><strong>Hora:</strong> ' . htmlspecialchars($row['hora']) . '</p>';
                echo '<p><strong>Duración:</strong> ' . htmlspecialchars($row['duracion']) . ' minutos</p>';
                echo '<p><strong>Estado:</strong> <span class="estado">' . htmlspecialchars($row['estado']) . '</span></p>';
                echo '<p><strong>Tema específico:</strong> ' . htmlspecialchars($row['tema']) . '</p>';
                echo '<input type="hidden" name="id_sesion" class="id_sesion" value="' . htmlspecialchars($row['id_sesion']) . '">';
                echo '<div class="acciones">';
                echo '<button class="btn btn-aceptar" data-accion="aceptar" data-id="' . htmlspecialchars($row['id_sesion']) . '">Aceptar</button>';
                echo '<button class="btn btn-rechazar" data-accion="rechazar" data-id="' . htmlspecialchars($row['id_sesion']) . '">Rechazar</button>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $(".btn").click(function(e) {
                e.preventDefault(); 
                var sesionId = $(this).data("id"); 
                var accion = $(this).data("accion"); 
                $.ajax({
                    url: "procesar_solicitud.php",
                    type: "POST",
                    data: {
                        id_sesion: sesionId,
                        accion: accion
                    },
                    success: function(response) {
                        
                        alert(response); 
                        if (accion === "aceptar") {
                            $("#solicitud-" + sesionId).find(".estado").text("Aceptada").addClass("aceptada").removeClass("pendiente");
                        } else if (accion === "rechazar") {
                            $("#solicitud-" + sesionId).find(".estado").text("Rechazada").addClass("rechazada").removeClass("pendiente");
                        }
                    },
                    error: function() {
                        alert("Hubo un error al procesar la solicitud.");
                    }
                });
            });
        });
    </script>
</body>
</html>

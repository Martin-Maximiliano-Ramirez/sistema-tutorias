<?php
session_start();
include("conexion.php");

if (isset($_SESSION['matricula'])) {
    $matricula = $_SESSION['matricula'];
} else {
    echo "<p style='color: red; text-align: center;'>Debes iniciar sesión para ver tus tutorías.</p>";
    exit;
}

$sql = "SELECT 
            u.matricula,
            u.nombre, 
            u.apellido_p,
            u.apellido_m,
            s.id_sesion AS id_sesion,
            s.id_tutorado,
            s.duracion,
            s.id_tutor, 
            s.hora,
            s.tema,
            s.fecha,
            s.titulo,
            s.estado
        FROM usuarios u
        INNER JOIN sesiones s ON u.matricula = s.id_tutor
        WHERE s.id_tutorado = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $matricula);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizador de Tutorías</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .tutorias {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .tutoria {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
            width: 300px;
        }
        .tutoria h2 {
            color: #2c3e50;
            margin-top: 0;
            font-size: 1.2em;
        }
        .tutoria p {
            margin: 10px 0;
            font-size: 0.95em;
        }
        .estado {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
        }
        .pendiente {
            background-color: #f39c12;
            color: #fff;
        }
        .aceptada {
            background-color: #2ecc71;
            color: #fff;
        }
        .rechazada {
            background-color: #e74c3c;
            color: #fff;
        }
        .completada {
            background-color: #8e44ad;
            color: #fff;
        }
        .btn {
            margin-top: 10px;
            display: inline-block;
            background-color: #3498db;
            color: #fff;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <h1>Mis Tutorías</h1>
    <div class="tutorias">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $estado = strtolower(trim($row['estado']));
                $id_sesion = $row['id_sesion'];
                $mostrarEvaluacion = false;

                $fechaHoraSesion = new DateTime($row['fecha'] . ' ' . $row['hora']);
                $ahora = new DateTime();

                // Si la sesión ya pasó y aún está en aceptada, actualizar a completada
                if ($estado === 'aceptada' && $ahora >= $fechaHoraSesion) {
                    $update = $conexion->prepare("UPDATE sesiones SET estado = 'completada' WHERE id_sesion = ?");
                    $update->bind_param("i", $id_sesion);
                    $update->execute();
                    $update->close();
                    $estado = 'completada';
                }

                // Verificar si la sesión ya fue evaluada
                if ($estado === 'completada') {
                    $sqlEval = "SELECT 1 FROM evaluaciones WHERE id_sesion = ?";
                    $stmtEval = $conexion->prepare($sqlEval);
                    $stmtEval->bind_param("i", $id_sesion);
                    $stmtEval->execute();
                    $stmtEval->store_result();
                    if ($stmtEval->num_rows === 0) {
                        $mostrarEvaluacion = true;
                    }
                    $stmtEval->close();
                }

                // Clase de color para el estado
                $clase_estado = in_array($estado, ['pendiente', 'aceptada', 'rechazada', 'completada']) ? $estado : 'pendiente';

                echo '<div class="tutoria">';
                echo '<h2>' . htmlspecialchars($row['titulo']) . '</h2>';
                echo '<p><strong>Fecha solicitada:</strong> ' . htmlspecialchars($row['fecha']) . '</p>';
                echo '<p><strong>Hora:</strong> ' . htmlspecialchars($row['hora']) . '</p>';
                echo '<p><strong>Duración:</strong> ' . htmlspecialchars($row['duracion']) . ' minutos</p>';
                echo '<p><strong>Tutor:</strong> ' . htmlspecialchars($row['nombre']) . ' ' . htmlspecialchars($row['apellido_p']) . ' ' . htmlspecialchars($row['apellido_m']) . '</p>';
                echo '<p><strong>Estado:</strong> <span class="estado ' . $clase_estado . '">' . ucfirst($estado) . '</span></p>';

                if ($mostrarEvaluacion) {
                    echo '<a href="evaluarTutoria.php?id_sesion=' . $id_sesion . '" class="btn">Evaluar</a>';
                } elseif ($estado === 'completada') {
                    echo '<p style="color: #888; font-size: 0.9em;">Ya evaluada</p>';
                }

                echo '</div>';
            }
        } else {
            echo "<p style='text-align: center; color: #555;'>No tienes solicitudes de tutoría pendientes.</p>";
        }
        ?>
    </div>
</body>
</html>

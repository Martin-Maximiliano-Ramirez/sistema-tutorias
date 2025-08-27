<?php
session_start();
include("conexion.php"); 
$matricula = $_GET['matricula'];


$sql = "SELECT 
        u.matricula,
        u.nombre,
        u.apellido_p,
        u.apellido_m
        FROM usuarios u
        INNER JOIN tutores t
        ON u.matricula = t.id_tutor
        WHERE u.matricula = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $matricula);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $matricula = $row['matricula'];
    $nombre = $row['nombre'];
    $apellido_p = $row['apellido_p'];
    $apellido_m = $row['apellido_m'];
} else {
    echo "Tutor no encontrado";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar Tutoría</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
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
        form {
            display: grid;
            gap: 15px;
        }
        label {
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            height: 100px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Solicitar Tutoría</h1>

        <?php if (strtolower($_SESSION['id_tipo']) == 'estudiante'): ?>
            <form action="registrarSesion.php" method="post">
                <div>
                    <label for="nombre">Nombre completo:</label>
                    <input type="text" id="nombre" name="nombre" 
                        value="<?php if(isset($_SESSION['correo'])){echo $_SESSION['nombre'] . " ". $_SESSION['apellido_p'] . " " . $_SESSION['apellido_m'] . " " . $_SESSION['matricula'];} ?>" 
                        required readonly>
                </div>
                <div>
                    <label for="email">Correo electrónico:</label>
                    <input type="email" id="email" name="email" 
                        value="<?php if(isset($_SESSION['correo'])){echo $_SESSION['correo'];} ?>" 
                        required readonly>
                </div>
                <div>
                    <label for="tutor">Solicitar tutoría a:</label>
                    <input type="text" id="tutor" name="tutor" 
                        value="<?= htmlspecialchars($nombre . ' '. $apellido_p . ' ' . $apellido_m . " ". $matricula) ?>" 
                        required readonly>
                </div>
                <div>
                    <label for="id_tutor">Matrícula del tutor:</label>
                    <input type="text" id="id_tutor" name="id_tutor" value="<?= htmlspecialchars($matricula) ?>" required readonly>
                </div>
                <div>
                    <label for="fecha">Fecha preferida:</label>
                    <input type="date" id="fecha" name="fecha" required>
                </div>
                <div>
                    <label for="hora">Hora preferida:</label>
                    <input type="time" id="hora" name="hora" required>
                </div>
                <div>
                    <label for="duracion">Duración (en minutos):</label>
                    <input type="number" id="duracion" name="duracion" min="30" max="120" step="30" value="60" required>
                </div>
                <div>
                    <label for="titulo">Materia:</label>
                    <input type="text" id="titulo" name="titulo" required placeholder="Añade el nombre de la materia relacionada">
                </div>
                <div>
                    <label for="tema">Tema específico:</label>
                    <textarea id="tema" name="tema" placeholder="Describe brevemente el tema que quieres tratar en la tutoría" required></textarea>
                </div>
                <div>
                    <button type="submit">Solicitar Tutoría</button>
                </div>
            </form>
        <?php else: ?>
            <p class="error">Solo los estudiantes pueden solicitar tutorías.</p>
        <?php endif; ?>
    </div>
</body>
</html>

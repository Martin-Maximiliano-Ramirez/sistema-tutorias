<?php
include("conexion.php");
$matricula = $_GET['matricula'];


$sql = "SELECT 
        u.matricula,
        u.foto,
        u.nombre,
        u.apellido_p,
        u.apellido_m,
        u.correo,
        u.carrera,
        u.semestre,
        u.direccion,
        t.bio,
        t.materia,
        t.horario
        FROM usuarios u
        INNER JOIN tutores t ON u.matricula = t.id_tutor
        WHERE u.matricula = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $matricula);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $matricula = $row['matricula'];
    $foto = $row['foto'];
    $nombre = $row['nombre'];
    $apellido_p = $row['apellido_p'];
    $apellido_m = $row['apellido_m'];
    $correo = $row['correo'];
    $carrera = $row['carrera'];
    $semestre = $row['semestre'];
    $direccion = $row['direccion'];
    $bio = $row['bio'];
    $materia = $row['materia'];
    $horario = $row['horario'];
} else {
    echo "Tutor no encontrado";
    exit;
}

$sqlPromedio = "SELECT AVG(puntuacion) AS promedio FROM evaluaciones WHERE id_tutor = ?";
$stmtPromedio = $conexion->prepare($sqlPromedio);
$stmtPromedio->bind_param("s", $matricula);
$stmtPromedio->execute();
$resultPromedio = $stmtPromedio->get_result();
$promedio = 0;

if ($rowProm = $resultPromedio->fetch_assoc()) {
    $promedio = round($rowProm['promedio'], 1);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil del Tutor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-right: 20px;
        }
        .name {
            font-size: 24px;
            font-weight: bold;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stars {
            color: #ffd700;
            font-size: 20px;
        }
        .contact-button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            text-align: center;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
        }
        .contact-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <img src="data:image/jpeg;base64,<?= base64_encode($foto) ?>" alt="Foto de <?= htmlspecialchars($nombre) ?>" class="avatar">
            <div>
                <h1 class="name"><?= htmlspecialchars("$nombre $apellido_p $apellido_m") ?></h1>
                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= urlencode($correo) ?>&su=Consulta%20sobre%20Tutorías&body=Hola%20<?= urlencode($nombre) ?>,%0A%0AQuisiera%20saber%20más%20sobre%20tus%20tutorías."
                   target="_blank"
                   style="color: #1a73e8; text-decoration: none;">
                    <?= htmlspecialchars($correo) ?>
                </a>
            </div>
        </div>

        <div class="section">
            <p class="section-title">Información Académica</p>
            <p>👤 Carrera: <?= htmlspecialchars($carrera) ?></p>
            <p>*️⃣ Semestre: <?= htmlspecialchars($semestre) ?></p>
            <p>#️⃣ Matrícula: <?= htmlspecialchars($matricula) ?></p>
        </div>

        <div class="section">
            <p class="section-title">Descripción</p>
            <p><?= htmlspecialchars($bio) ?></p>
        </div>

        <div class="section">
            <p class="section-title"><strong>📚 Materias:</strong></p>
            <ul>
                <?php
                $materiasArray = explode(", ", $materia);
                foreach ($materiasArray as $m) {
                    echo "<li>" . htmlspecialchars($m) . "</li>";
                }
                ?>
            </ul>
        </div>

        <div class="section">
            <p class="section-title"><strong>⌚ Horario:</strong></p>
            <ul>
                <?php
                $horariosArray = explode("\n", $horario);
                foreach ($horariosArray as $h) {
                    echo "<li>" . htmlspecialchars($h) . "</li>";
                }
                ?>
            </ul>
        </div>

        <div class="section">
        <a href="info_punt.php?matricula=<?= urlencode($matricula) ?>" style="text-decoration: none">
            <p class="section-title">Puntuación</p>
            <span class="stars">
                <?php
                $estrellasLlenas = floor($promedio);
                $estrellasVacias = 5 - $estrellasLlenas;
                for ($i = 0; $i < $estrellasLlenas; $i++) echo "★";
                for ($i = 0; $i < $estrellasVacias; $i++) echo "☆";
                ?>
            </span>
            <?= $promedio ?>
            </a>
        </div>

        <a href="solicitarTutoria.php?matricula=<?= urlencode($matricula) ?>" class="contact-button">
            Contactar a <?= htmlspecialchars($nombre) ?>
        </a>
    </div>
</body>
</html>

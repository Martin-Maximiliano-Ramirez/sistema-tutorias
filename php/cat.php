<?php
include("conexion.php");
$sql = "SELECT 
        u.matricula,
        u.foto,
        u.nombre,
        u.apellido_p,
        u.apellido_m,
        t.bio,
        t.materia
        FROM usuarios u
        INNER JOIN tutores t
        ON u.matricula = t.id_tutor";
$result = $conexion->query($sql);

$tutors = [];
while ($row = $result->fetch_assoc()) {
    $tutors[] = $row;
}

function cortarTexto($texto, $longitud = 100) {
    if (strlen($texto) > $longitud) {
        return substr($texto, 0, $longitud) . '...';
    }
    return $texto;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Tutores</title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .search-container {
            margin-bottom: 20px;
            text-align: center;
        }
        #search-input {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        .tutor-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .tutor-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
            position: relative;
        }

        .tutor-card:hover {
            transform: translateY(-5px);
        }

        .profile-container {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .blur-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            filter: blur(15px);
            transform: scale(1.1);
            z-index: 1;
        }

        .tutor-image {
            position: relative;
            z-index: 2;
            max-width: 200px;
            max-height: auto;
            object-fit: cover;
            border-radius: 0%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .tutor-info {
            padding: 20px;
        }

        .tutor-name {
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .tutor-description {
            font-size: 0.9em;
            color: #666;
        }

        .tutor-subjects {
            margin-top: 10px;
            font-size: 0.8em;
            color: #822d1a;
        }

        @media (max-width: 768px) {
            .tutor-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Catálogo de Tutores</h1>

        <div class="search-container">
            <input type="text" id="search-input" placeholder="Buscar por materia o palabra clave...">
        </div>

        <div class="tutor-grid">
            <?php foreach ($tutors as $tutor): ?>
                <div class="tutor-card" data-subjects="<?= htmlspecialchars($tutor['materia']) ?>">
                    <div class="profile-container">
                    <a href="tutor_info.php?matricula=<?= urlencode($tutor['matricula']) ?>" style="text-decoration: none;">   
                    <div class="blur-bg" style="background-image: url('data:image/jpeg;base64,<?= base64_encode($tutor['foto']) ?>');"></div>
                        
                        
                        <img src="data:image/jpeg;base64,<?= base64_encode($tutor['foto']) ?>" alt="Foto de <?= htmlspecialchars($tutor['nombre']) ?>" class="tutor-image">
                        
                        


                    </div>
                    <div class="tutor-info">
                        <h2 class="tutor-name"><?= htmlspecialchars($tutor['nombre'] . ' ' . $tutor['apellido_p'] . ' ' . $tutor['apellido_m']) ?></h2>
                        <p class="tutor-description"><?= htmlspecialchars(cortarTexto($tutor['bio'], 100)) ?></p>
                        <p class="tutor-subjects"><strong>Materias:</strong> <?= htmlspecialchars($tutor['materia']) ?></p>
                    </div>

            </a>

                </div>
            <?php endforeach; ?>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const tutorCards = document.querySelectorAll('.tutor-card');

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();

                tutorCards.forEach(card => {
                    const cardContent = card.textContent.toLowerCase();
                    const subjects = card.dataset.subjects.toLowerCase();
                    if (cardContent.includes(searchTerm) || subjects.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>

</body>
</html>

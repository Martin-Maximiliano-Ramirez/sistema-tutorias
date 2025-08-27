<?php
session_start();
include("conexion.php");
$id_sesion = $_GET['id_sesion'];

$sql = "SELECT id_sesion, id_tutor, id_tutorado FROM sesiones WHERE id_sesion = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $id_sesion);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $id_sesion = $row['id_sesion'];
    $id_tutor = $row['id_tutor'];
    $id_tutorado = $row['id_tutorado'];
} else {
    echo "sesión no encontrada";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Evaluación del Tutor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --pastel-purple: #8e44ad;
            --pastel-purple-dark: rgb(127, 58, 255);
        }

        .bg-pastel-purple {
            background-color: var(--pastel-purple) !important;
        }

        .btn-pastel-purple {
            background-color: var(--pastel-purple);
            border-color: var(--pastel-purple);
            color: white;
        }

        .btn-pastel-purple:hover {
            background-color: var(--pastel-purple-dark);
            border-color: var(--pastel-purple-dark);
        }

        .star, .autoeval-star {
            cursor: pointer;
            font-size: 2rem;
            color: #ccc;
        }

        .star.active, .star.hovered {
            color: #ffc107;
        }

        .rating-text {
            font-weight: bold;
            font-size: 1.1rem;
            margin-left: 10px;
        }

        .text-terrible, .text-mal {
            color: rgb(236, 94, 108);
        }

        .text-regular {
            color: rgb(102, 105, 109);
        }

        .text-bien, .text-genial {
            color: rgb(0, 168, 90);
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h1 class="text-center mb-4">Evaluación del Tutor</h1>
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-pastel-purple text-white">
                    <h4 class="card-title mb-0">¿Cómo fue tu experiencia?</h4>
                    <p class="card-text mb-0">Comparte tu experiencia y ayuda a mejorar la calidad de la tutoría</p>
                </div>
                <div class="card-body">
                    <form id="evaluationForm" method="POST" action="guardar_evaluacion.php">
                        <input type="hidden" name="id_sesion" value="<?php echo $id_sesion; ?>">
                        <input type="hidden" id="ratingInput" name="rating" value="0">
                        <input type="hidden" id="id_tutor" name="id_tutor" value="<?= htmlspecialchars($id_tutor) ?>">
                        <input type="hidden" id="id_tutorado" name="id_tutorado" value="<?= htmlspecialchars($id_tutorado) ?>">

                        <!-- Evaluación del Tutor -->
                        <div class="mb-4">
                            <label class="form-label">Puntuación</label>
                            <div class="d-flex align-items-center" id="starsContainer">
                                <i class="bi bi-star-fill star" data-value="1"></i>
                                <i class="bi bi-star-fill star" data-value="2"></i>
                                <i class="bi bi-star-fill star" data-value="3"></i>
                                <i class="bi bi-star-fill star" data-value="4"></i>
                                <i class="bi bi-star-fill star" data-value="5"></i>
                                <span class="ms-2 fs-5 fw-medium" id="ratingValue"></span>
                                <span id="ratingText" class="rating-text"></span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="comment" class="form-label">Comentarios (opcional)</label>
                            <textarea class="form-control" id="comment" name="comment" rows="5"
                                      placeholder="Comparte tu experiencia con este tutor..."></textarea>
                        </div>

                        <!-- Autoevaluación Interactiva -->
                        <div class="mb-4 border rounded p-3" id="autoevaluacion">
                            <h5><i class="bi bi-graph-up-arrow me-2"></i>Autoevaluación</h5>
                            <p class="text-muted mb-4">Evalúa tu comprensión del tema antes y después de la tutoría</p>

                            <div class="mb-3">
                                <label class="fw-medium">Comprensión <strong>ANTES</strong> de la tutoría</label><br>
                                <div class="d-flex align-items-center">
                                    <div id="ratingAntes" class="me-2"></div>
                                    <span id="textAntes" class="ms-2 text-muted"></span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-medium">Comprensión <strong>DESPUÉS</strong> de la tutoría</label><br>
                                <div class="d-flex align-items-center">
                                    <div id="ratingDespues" class="me-2"></div>
                                    <span id="textDespues" class="ms-2 text-muted"></span>
                                </div>
                            </div>

                            <div class="bg-light rounded px-3 py-2 position-relative">
                                <div class="fw-medium text-primary">Progreso de aprendizaje:</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div id="progressBar" class="progress-bar bg-primary" style="width: 0%;"></div>
                                </div>
                                <span id="badgeProgreso" class="position-absolute top-0 end-0 badge bg-dark mt-2 me-2">
                                    +0 puntos de mejora
                                </span>
                            </div>

                            <input type="hidden" name="comprension_antes" id="inputAntes" value="0">
                            <input type="hidden" name="comprension_despues" id="inputDespues" value="0">
                        </div>

                          <input type="hidden" id="id_tutor" name="id_tutor" value="<?= htmlspecialchars($id_tutor) ?>">
                          <input type="hidden" id="id_tutorado" name="id_tutorado" value="<?= htmlspecialchars($id_tutorado) ?>">
                        <button type="submit" class="btn btn-pastel-purple w-100" id="submitBtn">Enviar Evaluación</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Toast -->
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <strong class="me-auto" id="toastTitle">Notificación</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastMessage">Mensaje de notificación</div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Evaluación del tutor
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('ratingInput');
    const ratingValue = document.getElementById('ratingValue');
    const ratingText = document.getElementById('ratingText');
    const form = document.getElementById('evaluationForm');
    const toast = document.getElementById('toast');
    const toastTitle = document.getElementById('toastTitle');
    const toastMessage = document.getElementById('toastMessage');
    const bsToast = new bootstrap.Toast(toast);

    let currentRating = 0;
    const ratingDescriptions = {
        1: { text: "Terrible", class: "text-terrible" },
        2: { text: "Mal", class: "text-mal" },
        3: { text: "Regular", class: "text-regular" },
        4: { text: "Bien", class: "text-bien" },
        5: { text: "¡Genial!", class: "text-genial" }
    };

    stars.forEach(star => {
        star.addEventListener('mouseenter', () => {
            const value = parseInt(star.dataset.value);
            highlightStars(value, 'hovered');
            showRatingText(value, true);
        });

        star.addEventListener('mouseleave', () => {
            stars.forEach(s => s.classList.remove('hovered'));
            if (currentRating > 0) {
                showRatingText(currentRating, false);
            } else {
                ratingText.textContent = '';
                ratingText.className = 'rating-text';
            }
        });

        star.addEventListener('click', () => {
            const value = parseInt(star.dataset.value);
            currentRating = value;
            ratingInput.value = value;
            ratingValue.textContent = `${value}/5`;
            stars.forEach(s => s.classList.remove('active'));
            highlightStars(value, 'active');
            showRatingText(value, false);
        });
    });

    function highlightStars(value, className) {
        stars.forEach(s => {
            const starValue = parseInt(s.dataset.value);
            s.classList.toggle(className, starValue <= value);
        });
    }

    function showRatingText(value, isHover) {
        if (ratingDescriptions[value]) {
            const { text, class: className } = ratingDescriptions[value];
            ratingText.textContent = text;
            ratingText.className = 'rating-text ' + className;
        }
    }

    form.addEventListener('submit', function (e) {
        if (currentRating === 0) {
            e.preventDefault();
            showToast('Error', 'Por favor, selecciona una puntuación antes de enviar.', 'danger');
        }
    });

    function showToast(title, message, type) {
        toast.classList.remove('bg-success', 'bg-danger');
        if (type === 'success') {
            toast.classList.add('bg-success', 'text-white');
        } else if (type === 'danger') {
            toast.classList.add('bg-danger', 'text-white');
        }
        toastTitle.textContent = title;
        toastMessage.textContent = message;
        bsToast.show();
    }

    // Autoevaluación
    const autoeval = {
        ratingAntesContainer: document.getElementById('ratingAntes'),
        ratingDespuesContainer: document.getElementById('ratingDespues'),
        inputAntes: document.getElementById('inputAntes'),
        inputDespues: document.getElementById('inputDespues'),
        textAntes: document.getElementById('textAntes'),
        textDespues: document.getElementById('textDespues'),
        progressBar: document.getElementById('progressBar'),
        badgeProgreso: document.getElementById('badgeProgreso'),
        textos: ['Muy malo', 'Malo', 'Regular', 'Bueno', 'Excelente'],

        crearEstrellas(container, callback) {
            for (let i = 1; i <= 5; i++) {
                const star = document.createElement('i');
                star.classList.add('bi', 'bi-star-fill', 'autoeval-star', 'me-1');
                star.dataset.value = i;
                star.style.fontSize = '1.8rem';
                star.style.cursor = 'pointer';
                star.style.color = '#ccc';
                container.appendChild(star);

                star.addEventListener('mouseenter', () => this.resaltar(container, i, '#ffc107'));
                star.addEventListener('mouseleave', () => this.actualizar(container));
                star.addEventListener('click', () => {
                    container.dataset.rating = i;
                    callback(i);
                    this.actualizar(container);
                });
            }
            container.dataset.rating = 0;
        },

        resaltar(container, valor, color) {
            [...container.children].forEach(star => {
                star.style.color = parseInt(star.dataset.value) <= valor ? color : '#ccc';
            });
        },

        actualizar(container) {
            const rating = parseInt(container.dataset.rating || 0);
            this.resaltar(container, rating, '#ffc107');
        },

        actualizarProgreso() {
            const antes = parseInt(this.inputAntes.value || 0);
            const despues = parseInt(this.inputDespues.value || 0);
            const mejora = Math.max(0, despues - antes);
            const porcentaje = Math.min(100, (mejora / 5) * 100);
            this.progressBar.style.width = porcentaje + '%';
            this.badgeProgreso.textContent = `+${mejora} puntos de mejora`;
        },

        iniciar() {
            this.crearEstrellas(this.ratingAntesContainer, valor => {
                this.inputAntes.value = valor;
                this.textAntes.textContent = this.textos[valor - 1] || '';
                this.actualizarProgreso();
            });

            this.crearEstrellas(this.ratingDespuesContainer, valor => {
                this.inputDespues.value = valor;
                this.textDespues.textContent = this.textos[valor - 1] || '';
                this.actualizarProgreso();
            });
        }
    };

    autoeval.iniciar();
});
</script>
</body>
</html>

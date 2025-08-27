<?php
session_start();
if (isset($_SESSION['registro_exitoso'])):
?>
<!-- Modal de registro exitoso -->
<div class="modal fade" id="registroModal" tabindex="-1" aria-labelledby="registroModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="registroModalLabel">¡Registro exitoso!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <?php echo $_SESSION['registro_exitoso']; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Aceptar</button>
      </div>
    </div>
  </div>
</div>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    var registroModal = new bootstrap.Modal(document.getElementById('registroModal'));
    registroModal.show();
  });
</script>
<?php
unset($_SESSION['registro_exitoso']);
endif;
?>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de tutorías</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php

if (isset($_GET['mensaje'])) {
    echo "<div class='mensaje-exito'>" . htmlspecialchars($_GET['Registro Exitoso']) . "</div>";
}
?>
    <div class="blue-section">
        <div class="container">
            <header>
                <div class="logo">
                    <a href="https://uaeh.edu.mx/" style="text-decoration: none">
                        <img src="assets/img/tutor.png" alt="Your Brand Logo">
                    </a>
                </div>
                <nav class="desktop-nav">
                    <a href="login.php" class="btn-login">Iniciar sesión</a>
                    <a href="registro.php" class="btn-registro">Registrarse</a>
                </nav>
                <div class="menu-icon" id="menuToggle">☰</div>
                
                <!-- Menú móvil -->
                <div class="mobile-menu" id="mobileMenu">
                    <div class="mobile-menu-overlay" id="menuOverlay"></div>
                    <div class="mobile-menu-content">
                        <div class="mobile-menu-header">
                            <span class="close-menu" id="closeMenu">&times;</span>
                        </div>
                        <div class="mobile-menu-items">
                            <a href="login.php" class="mobile-menu-item">Iniciar sesión</a>
                            <a href="registro.php" class="mobile-menu-item">Registrarse</a>
                        </div>
                    </div>
                </div>
            </header>
            
            <main class="hero">
                <div class="hero-content">
                    <h1>Bienvenido</h1>
                    <h2>TutorConnect</h2>
                    <p>Conectamos estudiantes con tutores especializados del Instituto de Ciencias Básicas e Ingenierías para impulsar el éxito académico.</p>
                    <a href="registro.php" class="cta-button">Comienza ahora</a>
                </div>
                <div class="abstract-bg">
                    <div class="circle circle-1"></div>
                    <div class="circle circle-2"></div>
                    <div class="wave"></div>
                </div>
            </main>
        </div>
    </div>
    
    <section class="features-section">
        <h2 class="features-title">¿Por qué utilizar?</h2>
        <div class="features-container">
            <div class="feature-card">
                <img src="assets/img/icono1.png" alt="Aprendizaje Personalizado">
                <h3>Aprendizaje Personalizado</h3>
                <p>Sesiones de tutoría adaptadas a tus necesidades específicas.</p>
            </div>
            <div class="feature-card">
                <img src="assets/img/icono2.png" alt="Tutores Expertos">
                <h3>Tutores especializados</h3>
                <p>Conecta con tutores especializados en diversas materias.</p>
            </div>
            <div class="feature-card">
                <img src="assets/img/icono3.png" alt="Flexibilidad Horaria">
                <h3>Flexibilidad Horaria</h3>
                <p>Programa sesiones que se ajusten a tu horario y fechas.</p>
            </div>
        </div>
    </section>
    
    <section class="promo-fondo">
        <div class="promo-container">
            <div class="promo-text">
                <h1>¿Listo para mejorar tus calificaciones?</h1>
                <p>Únete ahora y da el primer paso hacia el éxito académico.</p>
                <a href="registro.php" class="boton-registro">Regístrate</a>
            </div>
            <div class="promo-image">
                <img src="assets/img/1.jpg" alt="Imagen promocional">
            </div>
        </div>
    </section>

    <script>
        // JavaScript para el menú hamburguesa
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menuToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            const closeMenu = document.getElementById('closeMenu');
            const menuOverlay = document.getElementById('menuOverlay');
            const body = document.body;

            // Abrir menú
            menuToggle.addEventListener('click', function() {
                mobileMenu.classList.add('active');
                body.style.overflow = 'hidden'; // Prevenir scroll del body
            });

            // Cerrar menú con X
            closeMenu.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                body.style.overflow = 'auto';
            });

            // Cerrar menú con overlay
            menuOverlay.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                body.style.overflow = 'auto';
            });

            // Cerrar menú al hacer clic en un enlace
            const menuItems = document.querySelectorAll('.mobile-menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', function() {
                    mobileMenu.classList.remove('active');
                    body.style.overflow = 'auto';
                });
            });

            // Cerrar menú con tecla Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
                    mobileMenu.classList.remove('active');
                    body.style.overflow = 'auto';
                }
            });
        });
    </script>
</body>
</html>




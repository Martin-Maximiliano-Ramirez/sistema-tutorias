<?php
session_start();
if (isset($_SESSION['error'])) {
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            var myModal = new bootstrap.Modal(document.getElementById("errorModal"));
            myModal.show();
        });
    </script>';
    $mensajeError = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<!-- Modal de Error -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="errorModalLabel">Error</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php echo isset($mensajeError) ? $mensajeError : ''; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Agrega Bootstrap si no lo tienes -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}



body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f0f4f8;
        }

 .header{
            display: flex;
            flex-direction: column;
            justify-content: space-between;
           
            padding: 10px 20px;
            background: #E24622;
            position: relative;
            height: 117.5px;
        }

        .header .top-section .logo img{
            width: 75px;
            align-items: center;
        }

        .navbar {
             display: flex;
             justify-content: space-between;
             align-items: center;
             background-color: #575756;
             padding: 10px 20px;
             height: 60px;
             position: relative; 
        }

        .center-links {
             position: absolute;
             left: 50%;
             transform: translateX(-50%);
            display: flex;
            gap: 30px; 
        }

        .nav-item {
            color: #ffffff;
            text-decoration: none;
            font-size: 16px;
            position: relative;
        }

        
.nav-item::after {
    content: '';
    display: block;
    width: 0;
    height: 2px;
    background-color: #ff0000;
    transition: width 0.3s ease;
    position: absolute;
    bottom: -5px;
    left: 0;
    
}

.nav-item:hover::after {
    width: 100%;
    font-weight: bold;
}

.nav-item:hover {
    color: #ff0000;
    font-weight: bold;
}


.login-container {
    
    width: 90%;
    max-width: 400px;
    margin: 2rem auto;
    padding: 2rem;
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

h2 {
    margin-bottom: 1rem;
}

p {
    color: #666;
    margin-bottom: 2rem;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    text-align: left;
    margin-bottom: 0.5rem;
    color: #333;
}

input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 0.8rem;
    margin-bottom: 1.5rem;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 1rem;
}

.password-container {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    font-size: 1rem;
    cursor: pointer;
}

.login-button {
    background-color: #3498db;
    color: white;
    padding: 0.8rem;
    border: none;
    border-radius: 4px;
    font-size: 1rem;
    cursor: pointer;
    margin-top: 1rem;
}

.login-button:hover {
    background-color: #333;
}

.links {
    margin-top: 1.5rem;
}

.links a {
    color: #007bff;
    text-decoration: none;
    font-size: 0.9rem;
}

.links a:hover {
    text-decoration: underline;
}

    </style>
    
</head>
<body>

    <div class="header">
        <div class="top-section">
            <div class="logo">
                <a href="index.php" style = "text-decoration = none">
                <img src="assets/img/Logo.png" alt="logo-uaeh">
                </a>
            </div>
        </div>

    </div>

    <nav class="navbar">
        <div class="center-links">
            <a href="#" class="nav-item">Iniciar sesión</a>
            <a href="#" class="nav-item">Crear cuenta</a>
        </div>
    </nav>


    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <p>Ingresa tus credenciales para acceder a tu cuenta</p>
        <form action="php/validar.php" method="POST">
            <label for="email">Correo Electrónico</label>
            <input type="email" name="correo" placeholder="tu@uaeh.edu.mx" required>

            <label for="password">Contraseña</label>
            <div class="password-container">
                <input type="password"  name="contrasena" placeholder="********" required>
                <button type="button" class="toggle-password"></button>
            </div>

            <input type="submit" class="login-button" value ="Entrar">
        </form>
    </div>
</body>
</html>
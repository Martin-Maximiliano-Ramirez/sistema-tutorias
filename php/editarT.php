<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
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
            width: 90%;
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 2rem;
        }
        /* Estilos del formulario */
        form {
            display: grid;
            gap: 1rem;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        input, select, textarea {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1rem;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #2980b9;
        }
        /* Estilos para la carga de imagen */
        .image-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .image-preview {
            width: 150px;
            height: 150px;
            border: 2px dashed #ddd;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        .file-input {
            display: none;
        }
        .file-label {
            cursor: pointer;
            padding: 0.5rem 1rem;
            background-color: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .file-label:hover {
            background-color: #e0e0e0;
        }

        .header{
            display: flex;
            flex-direction: column;
            justify-content: space-between;
           
            padding: 10px 20px;
            background: #E24622;
            position: relative;
            height: 97.5px;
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
             height: 40px;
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




        /* Responsive */
        @media (min-width: 768px) {
            .form-row {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
        }

        .additional-fields {
            display: block;
        }


    </style>
</head>
<body>

    <div class="container">
        <h1>Editar perfil</h1>
        <form action="actualizarT.php" method="POST" enctype="multipart/form-data">
            <div class="form-group image-upload">
                <label for="imagen">Foto de Perfil:</label>
                <div class="image-preview" id="imagePreview">
                    <?php
                     echo '<img id="imagenPreview" src="mostrar_foto.php" alt="Avatar de eusuario" class=profile-avatar>'
                    ?>
                </div>
                <input type="file" id="imagen" name="imagen" class="file-input" accept="image/*"  onchange="updateImagePreview(this)">
                <label for="imagen" class="file-label">Seleccionar Imagen</label>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" value="<?php if(isset($_SESSION['correo'])){echo $_SESSION['nombre'];} ?>" required>
                </div>
                <div class="form-group">
                    <label for="apellido_paterno">Apellido Paterno:</label>
                    <input type="text" id="apellido_paterno" name="apellido_paterno" value= "<?php if(isset($_SESSION['correo'])){echo $_SESSION['apellido_p'];} ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="apellido_materno">Apellido Materno:</label>
                    <input type="text" id="apellido_materno" name="apellido_materno" value= "<?php if(isset($_SESSION['correo'])){echo $_SESSION['apellido_m'];} ?>" required>
                </div>
                <div class="form-group">
                    <label for="matricula">Matrícula:</label>
                    <input type="text" id="matricula" name="matricula" value="<?php if(isset($_SESSION['correo'])){echo $_SESSION['matricula'];} ?>" required readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="correo">Correo Electrónico:</label>
                    <input type="email" id="correo" name="correo" value="<?php if(isset($_SESSION['correo'])){echo $_SESSION['correo'];} ?>" required>
                </div>
                <div class="form-group">
                    <label for="contrasena">Contraseña:</label>
                    <input type="password" id="contrasena" name="contrasena" value="<?php if(isset($_SESSION['correo'])){echo $_SESSION['contrasena'];} ?>" required>
                </div>
            </div>
            



            <div class="form-row">
                <div class="form-group">
                    <label for="carrera">Carrera:</label>
                    <select id="carrera" name="carrera">
                        <option value= "<?php if(isset($_SESSION['correo'])){echo $_SESSION['carrera'];} ?>">"<?php if(isset($_SESSION['correo'])){echo $_SESSION['carrera'];} ?>"</option>
                        <option value="Arquitectura">Arquitectura</option>
                        <option value="Biología">Biología</option>
                        <option value="Ciencias Computacionales">Ciencias Computacionales</option>
                        <option value="Física y Tecnología Avanzada">Física y Tecnología Avanzada</option>
                        <option value="Ingeniería Civil">Ingeniería Civil</option>
                        <option value="Ingeniería en Control Automático y Robótica">Ingeniería en Control Automático y Robótica</option>
                        <option value="Ingeniería en Electrónica">Ingeniería en Electrónica</option>
                        <option value="Ingeniería en Geología Ambiental">Ingeniería en Geología Ambiental</option>
                        <option value="Ingeniería Industrial">Ingeniería Industrial</option>
                        <option value="Ingeniería en Minero Metalúrgica">Tecnologías de la Información</option>
                        <option value="Ingeniería en Telecomunicaciones">Ingeniería en Telecomunicaciones</option>
                        <option value="Licenciatura en Ingenirería de Materiales">Licenciatura en Ingenirería de Materiales</option>
                        <option value="Matemáticas Aplicadas">Matemáticas Aplicadas</option>
                        <option value="Química">Química</option>
                        <option value="Química de Alimentos">Química de Alimentos</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="semestre">Semestre:</label>
                    <select id="semestre" name="semestre" >
                        <option value="<?php if(isset($_SESSION['correo'])){echo $_SESSION['semestre'];} ?>"><?php if(isset($_SESSION['correo'])){echo $_SESSION['semestre'];} ?></option>
                        <option value="1">1er Semestre</option>
                        <option value="2">2do Semestre</option>
                        <option value="3">3er Semestre</option>
                        <option value="4">4to Semestre</option>
                        <option value="5">5to Semestre</option>
                        <option value="6">6to Semestre</option>
                        <option value="7">7mo Semestre</option>
                        <option value="8">8vo Semestre</option>
                        <option value="9">9no Semestre</option>
                        <option value="10">10mo Semestre</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="tel" id="telefono" name="telefono" value= "<?php if(isset($_SESSION['correo'])){echo $_SESSION['telefono'];} ?>" required>
                </div>
                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" value= "<?php if(isset($_SESSION['correo'])){echo $_SESSION['direccion'];} ?>" required>
                </div>
            </div>

            <div id="estudianteFields" class="additional-fields">
            
            </div>

            <div id="tutorFields" class="additional-fields">

                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion" name="descripcion"><?php if(isset($_SESSION['correo'])){echo $_SESSION['bio'];} ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="materia">Materia:</label>
                        <input type="text" id="materia" name="materia" value = "<?php if(isset($_SESSION['correo'])){echo $_SESSION['materia'];} ?> ">
                    </div>
                    <div class="form-group">
                        <label for="horario">Horario:</label>
                        <textarea id="horario" name="horario"><?php if(isset($_SESSION['correo'])){echo $_SESSION['horario'];} ?></textarea>
                    </div>
                </div>
            </div>

            
            <input type="submit" class="btn" name="register">
            
        </form>
    </div>
    <script>

function mostrarCamposAdicionales() {
            const tipoUsuario = document.getElementById("tipo_usuario").value;
            const estudianteFields = document.getElementById("estudianteFields");
            const tutorFields = document.getElementById("tutorFields");
            
            // Ocultar campos adicionales
            estudianteFields.style.display = "none";
            tutorFields.style.display = "none";
            
            // Mostrar campos específicos según el tipo de usuario
            if (tipoUsuario === "Estudiante") {
                estudianteFields.style.display = "block";
            } else if (tipoUsuario === "Tutor") {
                tutorFields.style.display = "block";
            }
        }



        document.getElementById('imagen').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        });

        function updateImagePreview(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('imagePreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
    </script>
</body>
</html>
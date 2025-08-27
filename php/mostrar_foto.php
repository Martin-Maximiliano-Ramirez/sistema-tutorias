<?php
session_start();

// Verificar si la imagen existe en la sesión
if (isset($_SESSION['foto'])) {
    $imagenBlob = $_SESSION['foto'];
    
    // Enviar la cabecera para que el navegador interprete la imagen
    header("Content-Type: image/jpeg");  // Ajustar el tipo MIME de acuerdo a tu imagen (image/png, etc.)
    
    // Imprimir el contenido binario de la imagen
    echo $imagenBlob;
} else {
    echo "Imagen no disponible.";
}
?>

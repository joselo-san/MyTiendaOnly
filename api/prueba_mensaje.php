<!DOCTYPE html>
<html>
<head>
    <title>SweetAlert en PHP</title>
    <!-- Incluir jQuery y SweetAlert desde un CDN -->
    <script src="code.jquery.com"></script>
    <script src="cdnjs.cloudflare.com"></script>
</head>
<body>

<?php
// Simulación de la respuesta de un formulario
if (isset($_POST['nombre'])) {
    // Procesar la información
    $nombre = $_POST['nombre'];

    // Verificar si el registro fue exitoso (ejemplo)
    if (!empty($nombre)) {
        // Lógica para guardar en base de datos
        
        // Mostrar alerta de éxito
        echo "<script>";
        echo "document.addEventListener('DOMContentLoaded', function() {"; // Espera a que el DOM esté listo
        echo "    Swal.fire({";
        echo "        icon: 'success',";
        echo "        title: '¡Guardado!',";
        echo "        text: 'El nombre '" . $nombre . "' ha sido guardado con éxito.',";
        echo "        confirmButtonText: 'Aceptar'";
        echo "    });";
        echo "});";
        echo "</script>";
    } else {
        // Mostrar alerta de error
        echo "<script>";
        echo "document.addEventListener('DOMContentLoaded', function() {";
        echo "    Swal.fire({";
        echo "        icon: 'error',";
        echo "        title: '¡Error!',";
        echo "        text: 'El nombre no puede estar vacío.',";
        echo "        confirmButtonText: 'Intentar de nuevo'";
        echo "    });";
        echo "});";
        echo "</script>";
    }
}
?>

<form method="post" action="">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre">
    <button type="submit">Guardar</button>
</form>

</body>
</html>
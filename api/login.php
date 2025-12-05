<?php
session_start();
require "conexion.php";

$usuario = $_POST['usuario'];
$password = $_POST['contrasena'];

$sql = "SELECT * FROM admin WHERE usuario = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $usuario);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {

    // si la contraseña está en texto normal
    if ($password == $row['contraseña']) {

        $_SESSION['usuario'] = $row['usuario'];
        header("Location: ../admin/dashboard.html");
        exit();

    } else {
        //echo "Contraseña incorrecta";
        echo "<script> alert('Contraseña incorrecta'); window.location.href = '../admin/login.html'; </script>";
    }

} else {
    //echo "El usuario no existe";
    
    //echo "<script> Swal.fire({ icon: 'error', title: 'Oops...!', text: 'Algo salió mal.', }); </script>";

    //echo "<script>alert('¡Este es un mensaje de alerta!');</script>";//muestra un mensaje de alerta
    echo "<script> alert('El usuario no existe'); window.location.href = '../admin/login.html'; </script>";
}
?>
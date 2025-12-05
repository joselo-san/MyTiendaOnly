<?php
include("conexion.php");

session_start();
$accion = $_POST['accion'] ?? '';

if ($accion == 'login') {
    $usuario = $_POST['usuario'];
    $contraseña = md5($_POST['contraseña']);
    $sql = "SELECT * FROM admin WHERE usuario='$usuario' AND contraseña='$contraseña'";
    $resp = $conn->query($sql);

    if ($resp->num_rows > 0) {
        $_SESSION['admin'] = $usuario;
        echo "ok";
    } else {
        echo "error";
    }
}

if ($accion == 'logout') {
    session_destroy();
    echo "ok";
}
?>
<?php
include("conexion.php");

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if ($accion == 'listar') {
    $res = $conn->query("SELECT * FROM categorias ORDER BY id DESC");
    $data = [];
    while ($row = $res->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
}

if ($accion == 'agregar') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $conn->query("INSERT INTO categorias (titulo, descripcion) VALUES ('$titulo','$descripcion')");
    echo "Categoría agregada correctamente";
}

if ($accion == 'editar') {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $conn->query("UPDATE categorias SET titulo='$titulo', descripcion='$descripcion' WHERE id=$id");
    echo "Categoría actualizada";
}

if ($accion == 'eliminar') {
    $id = $_POST['id'];
    $conn->query("DELETE FROM categorias WHERE id=$id");
    echo "Categoría eliminada";
}
?>
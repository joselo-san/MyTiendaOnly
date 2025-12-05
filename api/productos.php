<?php
include("conexion.php");

$accion = $_GET['accion'] ?? '';

if ($accion == 'listar_categorias') {
    $sql = "SELECT * FROM categorias ORDER BY titulo";
    $res = $conn->query($sql);
    $data = [];
    while ($row = $res->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
}

if ($accion == 'listar_productos') {
    $categoria = $_GET['categoria'] ?? 0;
    $sql = "SELECT * FROM productos";
    if ($categoria != 0) $sql .= " WHERE id_categoria = $categoria";
    $res = $conn->query($sql);
    $data = [];
    while ($row = $res->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
}
?>
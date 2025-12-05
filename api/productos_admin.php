<?php
include("conexion.php");

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if ($accion == 'listar') {
    $sql = "SELECT p.*, c.titulo AS categoria 
            FROM productos p 
            LEFT JOIN categorias c ON p.id_categoria = c.id
            ORDER BY p.id DESC";
    $res = $conn->query($sql);
    $data = [];
    while ($row = $res->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
}

if ($accion == 'agregar') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $id_categoria = $_POST['categoria'];

    // Imagen
    $nombreArchivo = "";
    if (!empty($_FILES['imagen']['name'])) {
        $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], "../assets/img/" . $nombreArchivo);
    }

    $conn->query("INSERT INTO productos (titulo, descripcion, precio, stock, id_categoria, imagen)
                  VALUES ('$titulo','$descripcion',$precio,$stock,$id_categoria,'$nombreArchivo')");
    echo "Producto agregado correctamente";
}

if ($accion == 'editar') {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $id_categoria = $_POST['categoria'];

    $nombreArchivo = "";
    if (!empty($_FILES['imagen']['name'])) {
        $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], "../assets/img/" . $nombreArchivo);
        $conn->query("UPDATE productos SET titulo='$titulo', descripcion='$descripcion', precio=$precio,
                      stock=$stock, id_categoria=$id_categoria, imagen='$nombreArchivo' WHERE id=$id");
    } else {
        $conn->query("UPDATE productos SET titulo='$titulo', descripcion='$descripcion', precio=$precio,
                      stock=$stock, id_categoria=$id_categoria WHERE id=$id");
    }

    echo "Producto actualizado";
}

if ($accion == 'eliminar') {
    $id = $_POST['id'];
    $res = $conn->query("SELECT imagen FROM productos WHERE id=$id");
    if ($res->num_rows > 0) {
        $img = $res->fetch_assoc()['imagen'];
        if ($img && file_exists("../assets/img/" . $img)) unlink("../assets/img/" . $img);
    }
    $conn->query("DELETE FROM productos WHERE id=$id");
    echo "Producto eliminado";
}
?>
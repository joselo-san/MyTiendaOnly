<?php
include("conexion.php");

// =====================================
//  ACCIONES DESDE ADMIN (GET y POST)
// =====================================

if (isset($_GET['accion']) && $_GET['accion'] == "listar") {

    $sql = "
        SELECT p.id, c.nombre, c.documento, c.telefono, p.fecha, p.estado
        FROM pedidos p
        INNER JOIN clientes c ON p.id_cliente = c.id
        ORDER BY p.id DESC
    ";

    $res = $conn->query($sql);

    $pedidos = [];
    while ($row = $res->fetch_assoc()) {
        $pedidos[] = $row;
    }

    echo json_encode($pedidos);
    exit;
}


if (isset($_GET['accion']) && $_GET['accion'] == "detalles") {

    $id = intval($_GET['id']);

    // 1. Información del pedido
    $sql = "
        SELECT p.id, p.fecha, p.estado,
               c.nombre, c.documento, c.telefono
        FROM pedidos p
        INNER JOIN clientes c ON p.id_cliente = c.id
        WHERE p.id = $id
    ";

    $pedido_res = $conn->query($sql);
    $pedido = $pedido_res->fetch_assoc();

    // 2. Productos del pedido
    $sql_det = "
        SELECT dp.cantidad, pr.titulo AS producto
        FROM detalle_pedido dp
        INNER JOIN productos pr ON pr.id = dp.id_producto
        WHERE dp.id_pedido = $id
    ";

    $det_res = $conn->query($sql_det);

    $detalles = [];
    while ($d = $det_res->fetch_assoc()) {
        $detalles[] = $d;
    }

    $respuesta = [
        "id" => $pedido["id"],
        "fecha" => $pedido["fecha"],
        "estado" => $pedido["estado"],
        "cliente" => [
            "nombre" => $pedido["nombre"],
            "documento" => $pedido["documento"],
            "telefono" => $pedido["telefono"]
        ],
        "detalles" => $detalles
    ];

    echo json_encode($respuesta);
    exit;
}

if (isset($_POST['accion']) && $_POST['accion'] == "actualizar_estado") {

    $id = intval($_POST['id']);
    $estado = $_POST['estado'];

    $conn->query("UPDATE pedidos SET estado = '$estado' WHERE id = $id");

    echo "Estado actualizado";
    exit;
}

if (isset($_POST['accion']) && $_POST['accion'] == "eliminar") {

    $id = intval($_POST['id']);

    $conn->query("DELETE FROM detalle_pedido WHERE id_pedido = $id");
    $conn->query("DELETE FROM pedidos WHERE id = $id");

    echo "Pedido eliminado";
    exit;
}


// =====================================
// REGISTRO NORMAL DE PEDIDO (CLIENTE)
// =====================================

$cliente = json_decode($_POST['cliente'], true);
$productos = json_decode($_POST['productos'], true);

if (!$cliente || !$productos) {
    echo "Error: No se recibieron los datos del pedido.";
    exit;
}

// Registrar cliente si no existe
$sql = "SELECT id FROM clientes WHERE documento = '{$cliente['documento']}' LIMIT 1";
$res = $conn->query($sql);

if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $id_cliente = $row['id'];
} else {
    $sql = "
        INSERT INTO clientes (nombre, documento, telefono)
        VALUES ('{$cliente['nombre']}', '{$cliente['documento']}', '{$cliente['telefono']}')
    ";
    $conn->query($sql);
    $id_cliente = $conn->insert_id;
}

// Crear pedido
$conn->query("
    INSERT INTO pedidos (id_cliente, estado)
    VALUES ($id_cliente, 'Solicitado')
");
$id_pedido = $conn->insert_id;

// Detalle de productos
foreach ($productos as $p) {

    $id_producto = $p['id'];
    $cantidad = $p['cantidad'];

    $conn->query("
        INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad)
        VALUES ($id_pedido, $id_producto, $cantidad)
    ");

    // Actualizar stock
    $conn->query("
        UPDATE productos SET stock = stock - $cantidad WHERE id = $id_producto
    ");
}

// Respuesta
echo "Pedido registrado correctamente. Número de pedido: #$id_pedido";

?>
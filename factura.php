<?php
require 'includes/auth.php';
require 'includes/db.php';

$fecha = $_POST['fecha'];
$recibo = $_POST['recibo'];
$codigo = $_POST['codigo_cliente'];
$nombre = $_POST['nombre_cliente'];
$comentario = $_POST['comentario'];

// Registrar cliente si no existe
$stmt = $conn->prepare("SELECT id FROM clientes WHERE codigo = ?");
$stmt->bind_param("s", $codigo);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    $stmt = $conn->prepare("INSERT INTO clientes (codigo, nombre) VALUES (?, ?)");
    $stmt->bind_param("ss", $codigo, $nombre);
    $stmt->execute();
    $cliente_id = $stmt->insert_id;
} else {
    $cliente_id = $res->fetch_assoc()['id'];
}

// Calcular total
$total = 0;
for ($i = 0; $i < count($_POST['articulo']); $i++) {
    $cantidad = $_POST['cantidad'][$i];
    $precio = $_POST['precio'][$i];
    $total += $cantidad * $precio;
}

// Insertar factura
$stmt = $conn->prepare("INSERT INTO facturas (numero, fecha, cliente_id, total, comentario) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssids", $recibo, $fecha, $cliente_id, $total, $comentario);
$stmt->execute();
$factura_id = $stmt->insert_id;

// Insertar detalles
for ($i = 0; $i < count($_POST['articulo']); $i++) {
    $art = $_POST['articulo'][$i];
    $cant = $_POST['cantidad'][$i];
    $prec = $_POST['precio'][$i];
    $sub = $cant * $prec;

    $stmt = $conn->prepare("INSERT INTO detalles (factura_id, articulo, cantidad, precio_unitario, total)
        VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isidd", $factura_id, $art, $cant, $prec, $sub);
    $stmt->execute();
}

echo "<script>alert('Factura guardada con éxito');window.print();window.location='index.php';</script>";

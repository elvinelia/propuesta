<?php
require 'includes/auth.php';
require 'includes/db.php';

$hoy = date('Y-m-d');
$res = $conn->query("SELECT COUNT(*) as total_facturas, SUM(total) as total_ventas FROM facturas WHERE fecha = '$hoy'");
$data = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reporte Diario</title>
</head>
<body>
    <h2>Reporte del día <?= $hoy ?></h2>
    <p>Total de facturas: <?= $data['total_facturas'] ?></p>
    <p>Total vendido: RD$<?= number_format($data['total_ventas'], 2) ?></p>
</body>
</html>

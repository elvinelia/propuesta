<?php
$host = "localhost";
$user = "root";
$pass = "rubicon30$"; // <-- tu contraseña real
$db = "larubia";

// Crear conexión directamente a la base de datos
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("❌ Error de conexión a la base de datos: " . $conn->connect_error);
}
?>

<?php
$host = 'localhost';
$user = 'root';
$pass = 'rubicon30$'; // ← Asegúrate de que no necesitas una contraseña aquí
$dbname = 'larubia';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// Crear base de datos si no existe
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
$conn->query($sql);
$conn->select_db($dbname);

// Crear tabla 'usuarios'
$conn->query("CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE,
    clave VARCHAR(255),
    rol VARCHAR(20) DEFAULT 'vendedor'
)");

// Crear tabla 'clientes'
$conn->query("CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE,
    nombre VARCHAR(100)
)");

// Crear tabla 'facturas'
$conn->query("CREATE TABLE IF NOT EXISTS facturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20),
    fecha DATE,
    cliente_id INT,
    total DECIMAL(10,2),
    comentario TEXT,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
)");

// Crear tabla 'detalles'
$conn->query("CREATE TABLE IF NOT EXISTS detalles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    factura_id INT,
    articulo VARCHAR(100),
    cantidad INT,
    precio_unitario DECIMAL(10,2),
    total DECIMAL(10,2),
    FOREIGN KEY (factura_id) REFERENCES facturas(id)
)");

// Insertar usuario demo (solo si no existe)
$pass_hash = password_hash('tareafacil25', PASSWORD_DEFAULT);
$conn->query("INSERT IGNORE INTO usuarios (usuario, clave) VALUES ('demo', '$pass_hash')");

echo "✅ Instalación completada correctamente.";
?>

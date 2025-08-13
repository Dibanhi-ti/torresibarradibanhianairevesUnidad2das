<?php
$host = '127.0.0.1';
$db = 'db_producto';
$usuario = 'root';
$contrasena = '';
$puerto = 3307;

try {
    $cnnPDO = new PDO("mysql:host=$host;port=$puerto;dbname=$db;charset=utf8", $usuario, $contrasena);
    $cnnPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error en la conexión: " . $e->getMessage());
}
?>
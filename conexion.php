<?php
// conexion.php
$host = 'localhost';
$usuario = 'root'; // Cambia según tu configuración
$password = ''; // Cambia según tu configuración
$base_datos = 'proyecto_sara';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$base_datos", $usuario, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->exec("SET CHARACTER SET utf8");
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
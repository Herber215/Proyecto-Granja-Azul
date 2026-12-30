<?php 
// Datos del servidor
$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "menu";

// Crear conexión usando mysqli
$conexion = new mysqli($servidor, $usuario, $password, $bd);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer codificación
$conexion->set_charset("utf8");

?>
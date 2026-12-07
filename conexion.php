<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "postulaciones1";

// 1. Aquí se crea la conexión
$conn = new mysqli($servidor, $usuario, $password, $base_datos);

// 2. Aquí se verifica si falló
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

?>
    
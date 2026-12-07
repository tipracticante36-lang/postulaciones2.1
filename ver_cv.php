<?php
// Omitimos la verificación estricta de sesión aquí para evitar que bloquee la vista del PDF
require_once 'conexion.php';

if (isset($_GET['cedula'])) {
    $cedula = $_GET['cedula'];

    // Obtenemos la ruta guardada en la base de datos
    $sql = "SELECT hoja_vida_ruta FROM postulantes WHERE cedula = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cedula);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($fila = $resultado->fetch_assoc()) {
        $ruta = $fila['hoja_vida_ruta'];

        // Verificamos si el archivo realmente existe en el disco C:
        if (file_exists($ruta)) {
            $es_descarga = isset($_GET['download']) && $_GET['download'] == '1';
            $disposicion = $es_descarga ? 'attachment' : 'inline';

            // Enviamos las cabeceras correctas para mostrar o descargar el PDF
            header('Content-Type: application/pdf');
            header('Content-Disposition: ' . $disposicion . '; filename="' . basename($ruta) . '"');
            header('Content-Length: ' . filesize($ruta));
            
            // Leemos y entregamos el archivo
            readfile($ruta);
            exit;
        } else {
            echo "El archivo no fue encontrado en la ruta de tu equipo: " . htmlspecialchars($ruta);
        }
    } else {
        echo "Registro no encontrado.";
    }
    $stmt->close();
} else {
    echo "Cédula no especificada.";
}
$conn->close();
?>
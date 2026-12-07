<?php
require_once 'conexion.php'; 
// 1. Forzar a PHP a mostrar cualquier error de código en la pantalla
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Procesar y sanitizar los datos provenientes del formulario HTML
    $nombre  = htmlspecialchars($_POST['nombres']); 
    $cedula  = htmlspecialchars($_POST['cedula']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $email    = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $profesion = htmlspecialchars($_POST['profesion']);
    $nivel_estudios = htmlspecialchars($_POST['nivel_estudios']);
    $estado_civil = htmlspecialchars($_POST['estado_civil']);
    $experiencia = htmlspecialchars($_POST['experiencia'] ?? '');
    // Procesar experiencia múltiple si viene en array
    if (is_array($experiencia)) {
        $experiencia = implode(", ", $experiencia);
    }
    
    $tiempo_experiencia = htmlspecialchars($_POST['tiempo_experiencia'] ?? '');
    // Procesar tiempo de experiencia múltiple si viene en array
    if (is_array($tiempo_experiencia)) {
        $tiempo_experiencia = implode(", ", $tiempo_experiencia);
    }

    $mensaje  = htmlspecialchars($_POST['mensaje']);
   
    // 3. CARPETA DE DESTINO GENERAL
    $carpeta_destino = "C:/hojasdevida/";
    if (!file_exists($carpeta_destino)) {
        mkdir($carpeta_destino, 0777, true);  
    }
    

    // ==========================================
    // 4. PROCESAR Y VALIDAR LA FOTO (CÁMARA)
    // ==========================================
    if (!isset($_FILES['foto_postulante']) || $_FILES['foto_postulante']['error'] !== UPLOAD_ERR_OK) {
        header("Location: index.php?mensaje=error");
        exit;
    }

    $foto_temporal = $_FILES['foto_postulante']['tmp_name'];
    $foto_tamano   = $_FILES['foto_postulante']['size'];
    $tamano_max_foto = 2 * 1024 * 1024; // Máximo 2 MB

    // Validar tamaño de la foto (Menos de 2 MB)
    if ($foto_tamano > $tamano_max_foto) {
        header("Location: index.php?mensaje=error");
        exit;
    }

    // Validar tipo real de la imagen con finfo
    $finfo_foto = finfo_open(FILEINFO_MIME_TYPE);
    $tipo_real_foto = finfo_file($finfo_foto, $foto_temporal);
    finfo_close($finfo_foto);

    $formatos_imagen_validos = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($tipo_real_foto, $formatos_imagen_validos)) {
        header("Location: index.php?mensaje=error");
        exit;
    }

    // Extensión de la foto
    $extension_foto = ($tipo_real_foto === 'image/png') ? 'png' : 'jpg';
    $nuevo_nombre_foto = "foto_" . $nombre . "_" . $cedula . "." . $extension_foto;
    // Limpiar caracteres extraños en el nombre del archivo por seguridad
    $nuevo_nombre_foto = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $nuevo_nombre_foto);
    $ruta_final_foto = $carpeta_destino . $nuevo_nombre_foto;


    // ==========================================
    // 5. PROCESAR Y VALIDAR LA HOJA DE VIDA (PDF)
    // ==========================================
    if (!isset($_FILES['hoja_vida']) || $_FILES['hoja_vida']['error'] !== UPLOAD_ERR_OK) {
        header("Location: index.php?mensaje=error");
        exit;
    }

    $archivo_temporal = $_FILES['hoja_vida']['tmp_name']; 
    $tamano_maximo_pdf = 5 * 1024 * 1024; // 5 MB

    if ($_FILES['hoja_vida']['size'] > $tamano_maximo_pdf) {
        header("Location: index.php?mensaje=error");
        exit;
    }

    $finfo_pdf = finfo_open(FILEINFO_MIME_TYPE);
    $tipo_real_pdf = finfo_file($finfo_pdf, $archivo_temporal);
    finfo_close($finfo_pdf);

    if ($tipo_real_pdf !== 'application/pdf') {
        header("Location: index.php?mensaje=error");
        exit;
    }

    $extension_pdf = pathinfo($_FILES['hoja_vida']['name'], PATHINFO_EXTENSION);
    $nuevo_nombre_pdf = "cv_" . $nombre . "_" . $cedula . "." . $extension_pdf;
    $nuevo_nombre_pdf = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $nuevo_nombre_pdf);
    $ruta_final_pdf = $carpeta_destino . $nuevo_nombre_pdf;


    // 6. MOVER ARCHIVOS E INSERTAR EN BASE DE DATOS
    if (move_uploaded_file($foto_temporal, $ruta_final_foto) && move_uploaded_file($archivo_temporal, $ruta_final_pdf)) {
        
        // NOTA: Asegúrate de tener la columna 'foto_ruta' en tu tabla 'postulantes'
        $sql = "INSERT INTO postulantes (nombre, cedula, telefono, email, profesion, nivel_estudios, estado_civil, experiencia, tiempo_experiencia, mensaje, hoja_vida_ruta, foto_ruta) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("ssssssssssss", $nombre, $cedula, $telefono, $email, $profesion, $nivel_estudios, $estado_civil, $experiencia, $tiempo_experiencia, $mensaje, $ruta_final_pdf, $ruta_final_foto);
            
            if ($stmt->execute()) {
                header("Location: index.php?mensaje=exito");
                exit;
            } else {
                header("Location: index.php?mensaje=error");
                exit;
            }
            $stmt->close();
        } else {
            header("Location: index.php?mensaje=error");
            exit;
        }

    } else {
        header("Location: index.php?mensaje=error");
        exit;
    }
} 

$conn->close();
?>
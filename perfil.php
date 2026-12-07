<?php
session_start();

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit;
}

require_once 'conexion.php';

$mensaje = '';
$error = '';

$correo_sesion = $_SESSION['admin_email'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nuevo_usuario = trim($_POST['usuario'] ?? '');
    $nuevo_email = trim($_POST['email'] ?? '');
    // Se reciben ambas variantes del nombre por compatibilidad
    $nueva_passaword = trim($_POST['passaword'] ?? $_POST['password'] ?? '');

    $patron_correo_seguro = '/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
    $patron_password_segura = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';

    if (!empty($nuevo_usuario) && !empty($nuevo_email)) {
        
        if (!preg_match($patron_correo_seguro, $nuevo_email)) {
            $error = "El correo electrónico contiene caracteres no permitidos o no tiene un formato válido.";
        } 
        elseif (!empty($nueva_passaword) && !preg_match($patron_password_segura, $nueva_passaword)) {
            $error = "La contraseña no cumple con todos los requisitos de seguridad obligatorios.";
        } 
        else {
            if (!empty($nueva_passaword)) {
                $password_hash = password_hash($nueva_passaword, PASSWORD_DEFAULT);
                $sql = "UPDATE administradores SET usuario = ?, email = ?, password_hash = ? WHERE email = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssss", $nuevo_usuario, $nuevo_email, $password_hash, $correo_sesion);
            } else {
                $sql = "UPDATE administradores SET usuario = ?, email = ? WHERE email = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sss", $nuevo_usuario, $nuevo_email, $correo_sesion);
            }
            
            if ($stmt) {
                try {
                    if ($stmt->execute()) {
                        $_SESSION['admin_user'] = $nuevo_usuario;
                        $_SESSION['admin_email'] = $nuevo_email;
                        $correo_sesion = $nuevo_email;
                        $mensaje = "¡Perfil actualizado correctamente!";
                    }
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() == 1062) {
                        $error = "El nombre de usuario o el correo electrónico ya están registrados.";
                    } else {
                        $error = "Error al actualizar el perfil: " . $e->getMessage();
                    }
                }
                $stmt->close();
            } else {
                $error = "Error en la preparación de la consulta.";
            }
        }
        
    } else {
        $error = "Los datos no pueden estar vacíos.";
    }
}

$sql_info = "SELECT usuario, email FROM administradores WHERE email = ?";
$stmt_info = $conn->prepare($sql_info);
$stmt_info->bind_param("s", $correo_sesion);
$stmt_info->execute();
$admin_data = $stmt_info->get_result()->fetch_assoc();
$stmt_info->close();


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="style.css">
    <style> 
        .nuevoadmi { max-width: 500px; width: 90%; background: #ffffff; padding: 30px; border-radius: 18px; box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08); margin: 50px auto; } 
        .volver { display: inline-block; margin-bottom: 15px; color: #19147e; text-decoration: none; font-weight: bold;}
        .volver:hover { text-decoration: underline;}
        .alerta-exito { background-color: #d1e7dd; color: #0f5132; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-weight: bold; font-size: 0.9rem; }
        .alerta-error { background-color: #f8d7da; color: #842029; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-weight: bold; font-size: 0.9rem; }
    </style>
</head>
<body style="display: block; min-height: 100vh;">
    <div class="nuevoadmi">
        <a href="admin.php" class="volver">&larr; Volver al panel</a>
        <h2>Editar Perfil de Administrador</h2>
        <p style="margin-bottom: 20px; color: #020208; font-size: 0.9rem;">Actualiza tus datos de acceso a continuación.</p>

        <?php if (!empty($mensaje)): ?>
            <div class="alerta-exito"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="alerta-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="perfil.php" method="POST" class="formulario" onsubmit="return validarEnvioPerfil(event)">

            <div class="grupo-campo">
                <label for="usuario">Nombre de usuario</label>
                <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($admin_data['usuario'] ?? ''); ?>" maxlength="30" autocomplete="off" required> 
            </div>
            
            <div class="grupo-campo">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($admin_data['email'] ?? ''); ?>" 
                    autocomplete="off" onkeydown="return bloquearSimbolos(event)" onblur="limpiarCorreo(this)"
                    placeholder="correo@ejemplo.com" maxlength="50" required>
            </div>

            <div class="grupo-campo contenedor-password">
                <label for="passaword">Nueva Contraseña (Opcional)</label>
                <input type="password" id="passaword" name="passaword" autocomplete="new-password" maxlength="20" placeholder="Déjala en blanco para no cambiarla"
                       onfocus="mostrarCaja()" onblur="ocultarCaja()" oninput="validarPassword(this.value)">
                
                <div id="cajaRequisitos" class="caja-requisitos">
                    <p class="titulop">La contraseña debería cumplir con los siguientes requerimientos, máximo 20 caracteres:</p>
                    <ul class="requisitos-password">
                        <li id="req-largo">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/></svg>
                            Mínimo 8 caracteres
                        </li>
                        <li id="req-minus">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/></svg>
                            Una letra minúscula
                        </li>
                        <li id="req-mayus">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/></svg>
                            Una letra mayúscula
                        </li>
                        <li id="req-num">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/></svg>
                            Un número
                        </li>
                        <li id="req-especial">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/></svg>
                            Un carácter especial (., *, +, etc.)
                        </li>
                    </ul>
                </div>
            </div>
            
            <button type="submit" style="margin-top: 15px;">Guardar Cambios</button>
        </form>
        <div style="text-align: center; font-size: 0.85rem; color: #64748b; margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
            Página creada por <strong style="color: #dc2626;">Yeison Gómez</strong> &copy; 2026.
        </div>
    </div>

    <script src="scritpseguro1.js" defer></script>
</body>
</html>
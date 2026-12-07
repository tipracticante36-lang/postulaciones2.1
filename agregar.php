<?php
session_start();

// Bloqueo estricto de seguridad: Si no es superadmin, lo echamos.
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php"); exit;
}
if (($_SESSION['admin_rol'] ?? '') !== 'superadmin') {
    die("<div style='text-align:center; padding: 50px; font-family:sans-serif;'><h2>Acceso Denegado</h2><p>Solo un Superadministrador puede ver este módulo.</p><a href='admin.php'>Volver al panel</a></div>");
}

require_once 'conexion.php';

$mensaje = '';
$error = '';
$nuevo_usuario = '';
$nuevo_email = '';

// Proceso para eliminar (se mantiene igual, puedes conservarlo)
if (isset($_GET['eliminar_id'])) {
    $email_a_borrar = $_GET['eliminar_id'];
    $correo_sesion = $_SESSION['admin_email'] ?? '';
    
    if ($email_a_borrar === $correo_sesion) {
        $error = "No puedes eliminar tu propia cuenta mientras estás conectado.";
    } else {
        $sql_borrar = "DELETE FROM administradores WHERE email = ?";
        $stmt_b = $conn->prepare($sql_borrar);
        if ($stmt_b) {
            $stmt_b->bind_param("s", $email_a_borrar);
            $stmt_b->execute();
            $stmt_b->close();
        }
        header("Location: agregar.php");
        exit;
    }
}

// Proceso de registro de nuevo admin
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nuevo_usuario = trim($_POST['usuario'] ?? '');
    $nuevo_email = trim($_POST['email'] ?? '');
    $nueva_passaword = trim($_POST['passaword'] ?? '');
    $nuevo_rol = $_POST['rol'] ?? 'admin'; // <--- Nuevo campo capturado

    $patron_correo_seguro = '/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
    $patron_password_segura = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';

    if (!empty($nuevo_usuario) && !empty($nuevo_email) && !empty($nueva_passaword)) {
        if (!preg_match($patron_correo_seguro, $nuevo_email)) {
            $error = "El correo electrónico no tiene un formato válido.";
        } elseif (!preg_match($patron_password_segura, $nueva_passaword)) {
            $error = "La contraseña no cumple con los requisitos de seguridad.";
        } else {
            $password_hash = password_hash($nueva_passaword, PASSWORD_DEFAULT);
            
            // <-- Agregamos 'rol' a la consulta INSERT
            $sql = "INSERT INTO administradores (usuario, email, password_hash, rol) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            
            if ($stmt) {
                // <-- Cambiamos 'sss' a 'ssss' e incluimos la variable $nuevo_rol
                $stmt->bind_param("ssss", $nuevo_usuario, $nuevo_email, $password_hash, $nuevo_rol);
                try {
                    if ($stmt->execute()) {
                        $mensaje = "¡Usuario registrado correctamente!";
                        $nuevo_usuario = '';
                        $nuevo_email = '';
                    }
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() == 1062) {
                        $error = "El usuario o correo ya están registrados.";
                    } else {
                        $error = "Error: " . $e->getMessage();
                    }
                }
                $stmt->close();
            }
        }
    } else {
        $error = "Los datos no pueden estar vacíos.";
    }
}

// Actualizamos la consulta para traer el rol también
$sql_admins = "SELECT usuario, email, rol FROM administradores";
$resultado_admins = $conn->query($sql_admins);
?>
<!-- Resto de tu HTML de agregar.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Administradores</title>
    <!-- Tus estilos aquí -->
    <link rel="stylesheet" href="style.css">
    <style> 
        .nuevoadmi { max-width: 600px; width: 90%; background: #ffffff; padding: 30px; border-radius: 18px; box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08); margin: 50px auto; } 
        .volver { display: inline-block; margin-bottom: 15px; color: #19147e; text-decoration: none; font-weight: bold;}
        .alerta-exito { background-color: #d1e7dd; color: #0f5132; padding: 10px; border-radius: 8px; margin-bottom: 15px;}
        .alerta-error { background-color: #f8d7da; color: #842029; padding: 10px; border-radius: 8px; margin-bottom: 15px;}
        .grupo-campo { margin-bottom: 15px; }
        .grupo-campo label { display: block; font-weight: bold; margin-bottom: 5px; }
        .grupo-campo input, .grupo-campo select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="nuevoadmi">
        <a href="admin.php" class="volver">&larr; Volver al Panel Principal</a>
        <h2>Gestión de Administradores</h2>

        <?php if (!empty($mensaje)): ?> <div class="alerta-exito"><?php echo $mensaje; ?></div> <?php endif; ?>
        <?php if (!empty($error)): ?> <div class="alerta-error"><?php echo $error; ?></div> <?php endif; ?>

        <form action="agregar.php" method="POST">
            <div class="grupo-campo">
                <label for="usuario">Nombre de usuario</label>
                <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($nuevo_usuario); ?>" required> 
            </div>
            
            <div class="grupo-campo">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($nuevo_email); ?>" required>
            </div>

            <div class="grupo-campo">
                <label for="rol">Rol del Usuario</label>
                <select id="rol" name="rol" required>
                    <option value="admin">Administrador (Solo ver postulaciones)</option>
                    <option value="superadmin">Superadmin (Acceso Total)</option>
                </select>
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
            
            <button type="submit" style="background:#19147e; color:#fff; padding:10px 15px; border:none; border-radius:5px; cursor:pointer;">Guardar Usuario</button>
        </form>

        <hr style="margin: 30px 0;">

        <h3>Usuarios Registrados</h3>
        <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
            <thead>
                <tr style="background: #f1f5f9;">
                    <th style="padding: 8px; border: 1px solid #ccc;">Usuario</th>
                    <th style="padding: 8px; border: 1px solid #ccc;">Correo</th>
                    <th style="padding: 8px; border: 1px solid #ccc;">Rol</th>
                    <th style="padding: 8px; border: 1px solid #ccc;">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while($adm = $resultado_admins->fetch_assoc()): ?>
                    <tr>
                        <td style="padding: 8px; border: 1px solid #ccc;"><?php echo htmlspecialchars($adm['usuario']); ?></td>
                        <td style="padding: 8px; border: 1px solid #ccc;"><?php echo htmlspecialchars($adm['email']); ?></td>
                        <td style="padding: 8px; border: 1px solid #ccc;"><strong><?php echo ucfirst($adm['rol']); ?></strong></td>
                        <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">
                            <a href="?eliminar_id=<?php echo urlencode($adm['email']); ?>" style="color:red; text-decoration:none;" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <div style="text-align: center; font-size: 0.85rem; color: #64748b; margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
            Página creada por <strong style="color: #dc2626;">Yeison Gómez</strong> &copy; 2026.
        </div>
    </div>
    <script src="scritpseguro1.js" defer></script>
</body>
</html>
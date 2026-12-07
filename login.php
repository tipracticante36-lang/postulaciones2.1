<?php
session_start();
require_once 'conexion.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM administradores WHERE email = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($fila = $resultado->fetch_assoc()) {
            if (password_verify($password, $fila['password_hash']) || $password === $fila['password_hash']) {
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_user'] = $fila['usuario'];
                $_SESSION['admin_email'] = $fila['email'];
                $_SESSION['admin_rol'] = $fila['rol'] ?? 'admin'; // <-- LÍNEA AÑADIDA PARA EL ROL DE SUPERADMIN

                header("Location: admin.php");
                exit;
            } else {
                $error = "Correo o contraseña incorrectos.";
            }
        } else {
            $error = "Correo o contraseña incorrectos.";
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador</title>
    <link rel="stylesheet" href="style.css">
    <script src="scritpseguro1.js" defer></script>
</head>
<body>
    <main class="contenedor">
        <h2>Panel de Administración</h2>
        <p>Ingresa tu correo y contraseña.</p>
        
        <?php if (!empty($error)): ?>
            <div style="background-color: #f8d7da; color: #842029; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-weight: bold; font-size: 0.9rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="formulario">
            <div class="grupo-campo">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" 
                onkeydown="return bloquearSimbolos(event)" onblur="limpiarCorreo(this)" required>
            </div>
            <div class="grupo-campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Contraseña" maxlength="20" required>
            </div>
            <button type="submit">Entrar</button>
        </form>

        <div style="text-align: center; margin-top: 20px;">
            <a href="recuperar.php" style="color:#19147e; text-decoration: none; font-size: 0.9rem; font-weight: bold;">¿Olvidaste tu contraseña?</a>
        </div>
        
    </main>
    <script src="scritpseguro1.js" defer></script>
</body> 
</html>

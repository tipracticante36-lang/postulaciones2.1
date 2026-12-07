<?php
session_start();

// Validar que el usuario haya iniciado sesión
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit;
}

$nombre_usuario_actual = $_SESSION['admin_user'] ?? 'Administrador';
// Si no existe la variable de rol, se asume 'admin' por defecto
$rol_actual = $_SESSION['admin_rol'] ?? 'admin'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal - Menú de Módulos</title>
    <style>
        /* Estilos generales y limpieza */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            background-color: #f8fafc; 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh; 
        }

        /* Barra superior */
        .top-bar { 
            background: #19147e; 
            padding: 15px 25px; 
            color: white; 
            text-align: center;
            font-size: 1rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        /* Contenedor central */
        .dashboard-wrapper { 
            flex: 1; 
            padding: 40px 20px; 
            max-width: 1200px; 
            margin: 0 auto; 
            width: 100%;
        }
        
        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .dashboard-header h1 { color: #1e293b; margin-bottom: 10px; font-size: 2rem; }
        .dashboard-header p { color: #64748b; font-size: 1.1rem; }

        /* Contenedor Responsivo de los Módulos usando CSS Grid */
        .modulos-container { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); 
            gap: 25px; 
            justify-content: center;
        }
        
        /* Diseño de cada tarjeta (Módulo) */
        .modulo-card { 
            background: #ffffff; 
            padding: 35px 25px; 
            border-radius: 16px; 
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05); 
            text-align: center; 
            text-decoration: none; 
            transition: all 0.3s ease; 
            border-top: 5px solid #19147e; 
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .modulo-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.15); 
        }

        /* Iconos simulados con Emojis (puedes cambiarlos por FontAwesome o SVG) */
        .modulo-icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
        }

        .modulo-card h3 { 
            color: #19147e; 
            margin-bottom: 12px; 
            font-size: 1.3rem; 
        }
        .modulo-card p { 
            color: #64748b; 
            font-size: 0.95rem; 
            line-height: 1.5; 
        }

        /* Estilo especial para el botón de cerrar sesión */
        .modulo-rojo { border-top-color: #ef4444; }
        .modulo-rojo h3 { color: #ef4444; }

        /* Media Query extra para celulares muy pequeños */
        @media (max-width: 400px) {
            .dashboard-header h1 { font-size: 1.6rem; }
            .modulos-container { grid-template-columns: 1fr; }
        }
        /* Barra superior */
        .top-bar { 
            background: #19147e; 
            padding: 15px 25px; 
            color: white; 
            text-align: center;
            font-size: 1rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        /* barra creador */
        .creditos-creador {
            background: #c4c0c0;
            text-align: center;
            font-size: 1rem;
            padding: 15px 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            
        }
    </style>
</head>
<body>

    <div class="top-bar">
        Bienvenido al panel, <strong><?php echo htmlspecialchars($nombre_usuario_actual); ?></strong> 
        <span style="opacity: 0.8; font-size: 0.9rem;">(Nivel: <?php echo ucfirst($rol_actual); ?>)</span>
    </div>

    <div class="dashboard-wrapper">
        <div class="dashboard-header">
            <h1>Panel de Control Principal</h1>
            <p>Selecciona el módulo al que deseas acceder</p>
        </div>

        <div class="modulos-container">
            
            <!-- MÓDULO 1: Hojas de Vida (Visible para todos) -->
            <a href="hojas_de_vida.php" class="modulo-card">
                <div class="modulo-icon">📄​</div>
                <h3>Ver Hojas de Vida</h3>
                <p>Gestiona, busca y descarga los currículums de los postulantes.</p>
            </a>

            <!-- MÓDULO 2: Editar Perfil (Visible para todos) -->
            <a href="perfil.php" class="modulo-card">
                <div class="modulo-icon">📝​</div>
                <h3>Editar Mis Datos</h3>
                <p>Actualiza tu nombre de usuario, correo o cambia tu contraseña.</p>
            </a>

            <!-- MÓDULO 3: Administradores (SOLO VISIBLE PARA SUPERADMIN) -->
            <?php if ($rol_actual === 'superadmin'): ?>
            <a href="agregar.php" class="modulo-card">
                <div class="modulo-icon"></div>
                <h3>Gestión de Accesos</h3>
                <p>Crea, visualiza o elimina administradores y superadministradores.</p>
            </a>
            <?php endif; ?>

            <!-- MÓDULO 4: Cerrar Sesión (Visible para todos) -->
            <a href="login.php?logout=true" class="modulo-card modulo-rojo">
                <div class="modulo-icon"></div>
                <h3>Cerrar Sesión</h3>
                <p>Salir del sistema de forma segura para proteger tus datos.</p>
            </a>
            

        </div>
        
    </div>

    <div class="creditos-creador">
        Página creada por <strong style="color: #dc2626;">Yeison Gómez</strong> &copy; 2026.
    </div>
    
</body>
</html>
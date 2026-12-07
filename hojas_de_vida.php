<?php
// Iniciamos sesión
session_start();

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit;
}

require_once 'conexion.php';

// Proceso para eliminar una postulación individual
if (isset($_GET['eliminar'])) {
    $cedula_eliminar = $_GET['eliminar'];

    $sql_archivo = "SELECT hoja_vida_ruta, foto_ruta FROM postulantes WHERE cedula = ?";
    $stmt_arch = $conn->prepare($sql_archivo);
    $stmt_arch->bind_param("s", $cedula_eliminar);
    $stmt_arch->execute();
    $res_arch = $stmt_arch->get_result();

    if ($fila_arch = $res_arch->fetch_assoc()) {
        $ruta_fisica_pdf = $fila_arch['hoja_vida_ruta'];
        if (file_exists($ruta_fisica_pdf)) { unlink($ruta_fisica_pdf); }

        $ruta_fisica_foto = $fila_arch['foto_ruta'] ?? '';
        if (!empty($ruta_fisica_foto) && file_exists($ruta_fisica_foto)) { unlink($ruta_fisica_foto); }
    }
    $stmt_arch->close();

    $sql_del = "DELETE FROM postulantes WHERE cedula = ?";
    $stmt_del = $conn->prepare($sql_del);
    $stmt_del->bind_param("s", $cedula_eliminar);
    $stmt_del->execute();
    $stmt_del->close();

    header("Location: hojas_de_vida.php");
    exit;
}

// Proceso para eliminar TODOS los registros y archivos físicos
if (isset($_GET['eliminar_todo'])) {
    $sql_todos = "SELECT hoja_vida_ruta, foto_ruta FROM postulantes";
    $resultado_todos = $conn->query($sql_todos);

    if ($resultado_todos && $resultado_todos->num_rows > 0) {
        while ($fila = $resultado_todos->fetch_assoc()) {
            if (!empty($fila['hoja_vida_ruta']) && file_exists($fila['hoja_vida_ruta'])) { unlink($fila['hoja_vida_ruta']); }
            if (!empty($fila['foto_ruta']) && file_exists($fila['foto_ruta'])) { unlink($fila['foto_ruta']); }
        }
    }

    $conn->query("DELETE FROM postulantes");
    header("Location: hojas_de_vida.php");
    exit;
}

$orden = isset($_GET['orden']) && $_GET['orden'] == 'asc' ? 'ASC' : 'DESC';
$sql_list = "SELECT * FROM postulantes ORDER BY Fecha_registro $orden";
$resultado = $conn->query($sql_list);

$nombre_usuario_actual = $_SESSION['admin_user'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo - Hojas de Vida</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-contenedor { max-width: 100%; width: 95%; background: #ffffff; padding: 20px; border-radius: 18px; box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08); margin: 30px auto; box-sizing: border-box;}
        
        /* Contenedor responsivo para la tabla */
        .tabla-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; width: 100%; margin-top: 20px; }
        
        .tabla-cvs { width: 100%; border-collapse: collapse; font-size: 0.9rem; min-width: 1200px; /* Asegura que no se aplasten las columnas en móvil */ }
        .tabla-cvs th, .tabla-cvs td { padding: 10px 12px; border: 2px solid #c6c6c9; text-align: left; vertical-align: middle; }
        .tabla-cvs th { background-color: #19147e; color: white; white-space: nowrap; }
        .btn-accion { padding: 6px 10px; border-radius: 6px; text-decoration: none; color: white; font-size: 0.8rem; font-weight: 600; display: inline-block; margin-bottom: 4px; text-align: center; width: 80px; }
        .btn-ver { background-color: #19147e; }
        .btn-descargar { background-color: #10b981; }
        .btn-eliminar { background-color: #ef4444; border: none; cursor: pointer; }
        
        .filtros { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .menu-usuario { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; }
        .info-admin-header { font-size: 0.85rem; color: #19147e; font-weight: 600; background: #f1f5f9; padding: 6px 12px; border-radius: 6px; }
        .btn-volver-panel { background: #19147e; color: white; text-decoration: none; padding: 6px 15px; border-radius: 6px; font-weight: bold; font-size: 0.9rem; text-align: center; }
        .btn-volver-panel:hover { background: #110d5c; }
        .logout { color: #ef4444; text-decoration: none; font-size: 0.85rem; font-weight: bold; }
        .btnmasymenos { background-color: #19147e; border-radius: 5px; color: #f1f5f9; padding: 6px 10px; text-decoration: none; font-size: 0.9rem; font-weight: 600; }
        
        .seccion-titulo-buscador { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .input-buscador { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; width: 260px; outline: none; max-width: 100%; }
        .btn-buscar { background-color: #19147e; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 0.9rem; font-weight: 600; }

        .seccion-acciones-inferior { display: flex; justify-content: space-between; align-items: center; margin-top: 25px; flex-wrap: wrap; gap: 15px; }
        .btn-eliminar-todo { background-color: #dc2626; color: white; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-size: 0.9rem; font-weight: bold; }
        
        .foto-miniatura { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid #19147e; cursor: pointer; transition: transform 0.2s; }
        .foto-miniatura:hover { transform: scale(3.5); z-index: 10; position: relative; }

        /* Media Query para dispositivos móviles */
        @media (max-width: 768px) {
            .filtros { flex-direction: column; align-items: flex-start; }
            .menu-usuario { align-items: flex-start; width: 100%; }
            .seccion-titulo-buscador { width: 100%; }
            .input-buscador { width: 100%; flex-grow: 1; }
        }
    </style>
    <script>
        function confirmarEliminacion(cedula) {
            if (confirm("¿Estás seguro de que quieres eliminar la postulación de esta cédula?")) {
                window.location.href = "hojas_de_vida.php?eliminar=" + cedula;
            }
        }

        function confirmarEliminacionTotal() {
            if (confirm("¡ADVERTENCIA! ¿Estás seguro de borrar TODOS los datos, fotos y hojas de vida?")) {
                window.location.href = "hojas_de_vida.php?eliminar_todo=true";
            }
        }

        function filtrarTabla() {
            const input = document.getElementById('inputBuscador');
            const filtro = input.value.toLowerCase().trim();
            const filas = document.querySelectorAll('.fila-postulante');

            filas.forEach(fila => {
                const celdaNombre = fila.getElementsByTagName('td')[2]; 
                const celdaCedula = fila.getElementsByTagName('td')[3];

                if (celdaNombre && celdaCedula) {
                    if (celdaNombre.textContent.toLowerCase().includes(filtro) || celdaCedula.textContent.toLowerCase().includes(filtro)) {
                        fila.style.display = '';
                    } else {
                        fila.style.display = 'none';
                    }
                }
            });
        }
    </script>
</head>
<body style="display: block; min-height: 100vh; background-color: #f8fafc; margin: 0;">
    <div class="admin-contenedor">
        <div class="filtros">
            <div class="seccion-titulo-buscador">
                <h2 style="margin: 0; color: #1e293b;">Hojas de vida Recibidas</h2>
                <div style="display: flex; gap: 8px; align-items: center; width: 100%; max-width: 400px;">
                    <input type="text" id="inputBuscador" onkeyup="filtrarTabla()" maxlength="80" placeholder="Buscar nombre o cédula..." class="input-buscador">
                    <button type="button" onclick="filtrarTabla()" class="btn-buscar">Buscar</button>
                </div>
            </div>
            
            <div class="menu-usuario">
                <div class="info-admin-header">
                    Administrador: <span><?php echo htmlspecialchars($nombre_usuario_actual); ?></span>
                </div>
                <!-- Botón clave para navegar al panel central -->
                <a href="admin.php" class="btn-volver-panel">&larr; Volver al Menú Principal</a>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <a href="perfil.php" style="font-size: 0.85rem; font-weight: bold; color: #19147e; text-decoration: none;">Mi Perfil</a>
                    <a href="login.php?logout=true" class="logout">Cerrar Sesión</a>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 15px; flex-wrap: wrap;">
            <span style="font-weight: 600;">Ordenar por:</span>
            <a href="hojas_de_vida.php?orden=desc" class="btnmasymenos">Más recientes</a>
            <a href="hojas_de_vida.php?orden=asc" class="btnmasymenos">Menos recientes</a>
        </div>

        <!-- Contenedor con scroll horizontal para móviles -->
        <div class="tabla-responsive">
            <table class="tabla-cvs">
                <thead>
                    <tr>
                        <th>Fecha Registro</th>
                        <th>Foto</th>
                        <th>Nombres</th>
                        <th>Cédula</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Profesión</th>
                        <th>Nivel de estudios</th>
                        <th>Estado civil</th>
                        <th>Experiencia</th>
                        <th>Años Exp.</th>
                        <th>Mensaje</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="cuerpoTabla">
                    <?php if ($resultado && $resultado->num_rows > 0): ?>
                        <?php while($row = $resultado->fetch_assoc()): ?>
                            <tr class="fila-postulante">
                                <td style="white-space: nowrap;"><?php echo $row['fecha_registro']; ?></td>
                                
                                <td style="text-align: center;">
                                    <?php 
                                    if (!empty($row['foto_ruta']) && file_exists($row['foto_ruta'])): 
                                        $imageData = base64_encode(file_get_contents($row['foto_ruta']));
                                        $srcImg = 'data:image/jpeg;base64,' . $imageData;
                                    ?>
                                        <img src="<?php echo $srcImg; ?>" alt="Foto" class="foto-miniatura" title="Pasa el mouse para ampliar">
                                    <?php else: ?>
                                        <span style="font-size: 0.75rem; color: #999;">Sin foto</span>
                                    <?php endif; ?>
                                </td>

                                <td style="min-width: 150px;"><?php echo $row['nombre']; ?></td>
                                <td><?php echo $row['cedula']; ?></td>
                                <td><?php echo $row['telefono']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['profesion']; ?></td>
                                <td><?php echo $row['nivel_estudios']; ?></td>
                                <td><?php echo $row['estado_civil']; ?></td>
                                <td><?php echo $row['experiencia']; ?></td>
                                <td><?php echo $row['tiempo_experiencia']; ?></td>
                                <td style="min-width: 200px; max-width: 250px; white-space: normal;"><?php echo htmlspecialchars($row['mensaje']); ?></td>
                                
                                <td style="min-width: 90px; text-align: center;">
                                    <a href="ver_cv.php?cedula=<?php echo urlencode($row['cedula']); ?>" class="btn-accion btn-ver" target="_blank">Ver PDF</a>
                                    <a href="ver_cv.php?cedula=<?php echo urlencode($row['cedula']); ?>&download=1" class="btn-accion btn-descargar">Descargar</a>
                                    <button type="button" class="btn-accion btn-eliminar" onclick="confirmarEliminacion('<?php echo $row['cedula']; ?>')">Eliminar</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr id="filaMensajeVacio">
                            <td colspan="13" style="text-align: center; padding: 20px; color: #64748b; font-weight: 500;">No hay postulaciones registradas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <div class="seccion-acciones-inferior">
                <button type="button" class="btn-eliminar-todo" onclick="confirmarEliminacionTotal()">Eliminar todos los registros</button>
            </div>
        <?php endif; ?>

        <div style="text-align: center; font-size: 0.85rem; color: #64748b; margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
            Página creada por <strong style="color: #dc2626;">Yeison Gómez</strong> &copy; 2026.
        </div>
    </div>
</body>
</html>
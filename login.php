<?php
// Capturamos el mensaje que viene por la URL (si existe)
$mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Postulación</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        .alerta { padding: 15px; margin-bottom: 20px; border-radius: 6px; text-align: center; font-weight: bold; font-size: 0.95rem; }
        .alerta-exito { background-color: #d1fae5; color: #065f46; border: 1px solid #34d399; }
        .alerta-error { background-color: #fee2e2; color: #991b1b; border: 1px solid #f87171;}
        #div-otro { display: none; margin-top: 10px;}

        /* Estilos específicos para el módulo de la cámara */
        .seccion-camara {
            background: #f9fafb;
            border: 2px dashed #cbd5e1;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
        }
        .contenedor-video-foto {
            position: relative;
            width: 100%;
            max-width: 320px;
            margin: 0 auto 10px auto;
            background: #000;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 240px;
        }
        #video-camara, #foto-capturada {
            width: 100%;
            height: auto;
            max-height: 320px;
            object-fit: cover;
            display: block;
        }
        #foto-capturada {
            display: none; /* Oculto por defecto hasta que se tome la foto */
        }
        .controles-camara {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 10px;
        }
        .btn-camara {
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            font-size: 0.9rem;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-camara:active {
            background-color: #1d4ed8;
        }
        .btn-secundario {
            background-color: #4b5563;
        }
        .btn-secundario:active {
            background-color: #374151;
        }
    </style>
</head>
<body>
    <main class="contenedor">
        <h2>Formulario de postulación</h2>
        <p class="subtitulo">Por favor llena los datos para postular tu hoja de vida.</p>

        <?php if ($mensaje == 'exito'): ?>
            <div class="alerta alerta-exito">
                Registro correctamente. ¡Tus datos han sido enviados!
            </div>
        <?php elseif ($mensaje == 'error'): ?>
            <div class="alerta alerta-error">
                Error al cargar registro. Por favor, verifica e inténtalo de nuevo.
            </div>
        <?php endif; ?>

        <form action="procesar_postulaciones.php" method="post" enctype="multipart/form-data" class="formulario" id="formPostulacion">
            
            <!-- SECCIÓN DE CÁMARA ANTES DE NOMBRES -->
            <div class="grupo-campo seccion-camara">
                <label><strong>Fotografía del postulante</strong></label>
                <p style="font-size: 0.85rem; color: #6b7280; margin-bottom: 10px;">Tómate una foto clara desde tu celular.</p>
                
                <div class="contenedor-video-foto">
                    <!-- Video en tiempo real de la cámara -->
                    <video id="video-camara" autoplay playsinline></video>
                    <!-- Imagen estática resultante de la captura -->
                    <img id="foto-capturada" alt="Foto capturada">
                </div>

                <!-- Canvas oculto para procesar la captura de la foto -->
                <canvas id="canvas-foto" style="display:none;"></canvas>

                <!-- Input file oculto que se enviará por PHP con la foto tomada -->
                <input type="file" id="foto_file" name="foto_postulante" style="display:none;"  > <!-- Requiere lo borre -->

                <div class="controles-camara">
                    <button type="button" id="btn-capturar" class="btn-camara">📸 Tomar Foto</button>
                    <button type="button" id="btn-repetir" class="btn-camara btn-secundario" style="display:none;">🔄 Tomar de nuevo</button>
                </div>
                <small id="estado-camara" style="display:block; margin-top:8px; color: #dc2626; font-size:0.8rem;"></small>
            </div>
            <!-- FIN DE SECCIÓN DE CÁMARA -->

            <div class="grupo-campo">
                <label for="nombres">Nombre completo</label>
                <input type="text" id="nombres" name="nombres" placeholder="Tu nombre completo" maxlength="80" 
                pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+" oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
            </div>

            <div class="grupo-campo">
                <label for="cedula">Cédula</label>
                <input type="text" id="cedula" name="cedula" placeholder="Tu cédula" maxlength="10" 
                pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                title="La cédula debe tener exactamente 10 números, sin letras ni símbolos" autocomplete="off" required>
            </div>
            
            <div class="grupo-campo">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" placeholder="Escribe tu número de teléfono" 
                maxlength="10" pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                title="El teléfono debe tener exactamente 10 números, sin letras ni símbolos" required>
            </div>

            <div class="grupo-campo">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" maxlength="60" required>
            </div>

            <div class="grupo-campo">
                <label for="profesion">Profesión</label>
                <input type="text" id="profesion" name="profesion" placeholder="Tu profesión" maxlength="80" required>
            </div>

            <div class="grupo-campo">
                <label for="nivel_estudios">Nivel de estudios</label>
                <input type="text" id="nivel_estudios" name="nivel_estudios" placeholder="Tu nivel de estudios (bachiller, técnico, tecnólogo)" maxlength="80" required>
            </div>

            <div class="grupo-campo">
                <label for="estado_civil">Estado civil</label>
                <input type="text" id="estado_civil" name="estado_civil" placeholder="Tu estado civil (soltero, casado, divorciado)" maxlength="30" required>
            </div>
           
            <!-- Primer Select Múltiple Corregido -->
            <div class="grupo-campo">
                <label for="experiencia">Experencia en:</label>
                <select id="experiencia" name="experiencia" multiple class="select-multiple" onchange="verificarOtro(this)">
                    <option value="cultivo">Cultivo</option>
                    <option value="poscosecha">Poscosecha</option>
                    <option value="administrativo">Administrativo</option>
                    <option value="logistica">Logística</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>
           
            <div id="div-otro">
                <label for="experiencia_otro">Por favor, especifica cuál:</label><br>
                <input type="text" id="experiencia_otro" name="experiencia_otro">
            </div>

            <div class="grupo-campo">
                <label for="tiempo_experiencia">cuanto tiempo  (Selección múltiple):</label>
                <select id="tiempo_experiencia" name="tiempo_experiencia" multiple class="select-multiple">
                    <option value="1_2_años">1 a 2 años</option>
                    <option value="2_5_años">2 a 5 años</option>
                    <option value="5_10_años">5 a 10 años</option>
                    <option value="10_mas_años">10 o más años</option>
                    <option value="1_5_meses">1 a 5 meses</option>
                    <option value="6_12_meses">6 a 12 meses</option>
                </select>
                <small class="helper-text">En celular mantén presionada la pantalla o desliza para elegir varios. En PC usa Ctrl + Clic.</small>
            </div>

            <div class="grupo-campo">
                <label for="hoja_vida">Sube tu hoja de vida (Solo PDF)</label>
                <input type="file" id="hoja_vida" name="hoja_vida" accept=".pdf" required>
            </div>

            <div class="grupo-campo">
                <label for="mensaje_texto">Mensaje</label>
                <textarea id="mensaje" name="mensaje" placeholder="Escribe tu mensaje aquí" maxlength="250" rows="4" ></textarea>
            </div>
             
            <label class="opcion-check">
                <input type="checkbox" id="aceptoTerminos" required>
                <span class="texto-politicas">
                Acepto los <a href="#terminos" target="_blank">Términos y Condiciones</a> y autorizo el <a href="#datos" target="_blank">Uso de mis Datos Personales</a>.
                </span>
            </label>

            <button type="submit" id="btnEnviar" class="submit-btn">Enviar</button>
            
        </form>
    </main>

    <script>
        // Lógica de la Cámara
        const video = document.getElementById('video-camara');
        const fotoCapturada = document.getElementById('foto-capturada');
        const canvas = document.getElementById('canvas-foto');
        const btnCapturar = document.getElementById('btn-capturar');
        const btnRepetir = document.getElementById('btn-repetir');
        const inputFotoFile = document.getElementById('foto_file');
        const estadoCamara = document.getElementById('estado-camara');
        let streamCamara = null;

        // Iniciar la cámara frontal del celular automáticamente al cargar
        async function iniciarCamara() {
            try {
                streamCamara = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 720 }, height: { ideal: 720 } },
                    audio: false
                });
                video.srcObject = streamCamara;
                estadoCamara.textContent = '';
            } catch (err) {
                console.error("Error al acceder a la cámara: ", err);
                estadoCamara.textContent = "No se pudo acceder a la cámara. Revisa los permisos de tu navegador.";
            }
        }

        // Ejecutar al cargar la página
        window.addEventListener('load', iniciarCamara);

        // Tomar la foto
        btnCapturar.addEventListener('click', () => {
            if (!streamCamara) {
                alert("La cámara no está activa.");
                return;
            }

            const ancho = video.videoWidth || 640;
            const alto = video.videoHeight || 480;

            canvas.width = ancho;
            canvas.height = alto;
            const ctx = canvas.getContext('2d');
            
            // Dibujar el fotograma actual del video en el canvas
            ctx.drawImage(video, 0, 0, ancho, alto);

            // Convertir la imagen del canvas en un formato Blob (archivo JPG)
            canvas.toBlob((blob) => {
                const archivoFoto = new File([blob], "foto_postulante.jpg", { type: "image/jpeg" });

                // Asignar el archivo generado al input file oculto para que se mande por PHP
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(archivoFoto);
                inputFotoFile.files = dataTransfer.files;

                // Mostrar la foto estática y ocultar el video en tiempo real
                fotoCapturada.src = URL.createObjectURL(blob);
                fotoCapturada.style.display = 'block';
                video.style.display = 'none';

                // Alternar botones de control
                btnCapturar.style.display = 'none';
                btnRepetir.style.display = 'inline-block';
            }, 'image/jpeg', 0.9);
        });

        // Repetir la foto (volver a encender la cámara)
        btnRepetir.addEventListener('click', () => {
            fotoCapturada.style.display = 'none';
            video.style.display = 'block';
            inputFotoFile.value = ''; // Limpiar el archivo anterior

            btnRepetir.style.display = 'none';
            btnCapturar.style.display = 'inline-block';
        });

        // Validación de selección "Otro" en experiencia
        function verificarOtro(selectElement) {
            const divOtro = document.getElementById('div-otro');
            let esOtroSeleccionado = false;

            for (let i = 0; i < selectElement.options.length; i++) {
                if (selectElement.options[i].value === "Otro" && selectElement.options[i].selected) {
                    esOtroSeleccionado = true;
                    break;
                }
            }

            if (esOtroSeleccionado) {
                divOtro.style.display = "block";
            } else {
                divOtro.style.display = "none";
                const campoOtro = document.getElementById('experiencia_otro');
                if (campoOtro) campoOtro.value = ""; 
            }
        }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Postulación</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="contenedor">
        <h2>Formulario de postulación</h2>
        <p>Por favor llena los datos para postular tu hoja de vida.</p>
        <form action="procesar_postulacion.php" method="post" enctype="multipart/form-data" class="formulario">
            
            <div class="grupo-campo">
                <label for="nombres">Nombre completo</label>
                <input type="text" id="nombres" name="nombres" placeholder="Tu nombre completo" maxlength="80" 
                pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+" oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
            </div>

             <div class="grupo-campo">
                <label for="cedula">Cédula</label>
                <input type="text" id="cedula" name="cedula" placeholder="Tu cédula" maxlength="10" 
                pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" title="La cédula debe tener exactamente 10 números, sin letras ni símbolos" required>
            </div>
            
            <div class="grupo-campo">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" placeholder="Escribe tu número de teléfono" 
                maxlength="10" pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" title="El teléfono debe tener exactamente 10 números, sin letras ni símbolos" required>
            </div>


            <div class="grupo-campo">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" maxlength="60" required>
            </div>

            <div class="grupo-campo">
                <label for="hoja_vida">Sube tu hoja de vida (Solo PDF)</label>
                <input type="file" id="hoja_vida" name="hoja_vida" accept=".pdf" required>
            </div>

            <div class="grupo-campo">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje" placeholder="Escribe tu mensaje aquí" required></textarea>
            </div>

            <button type="submit">Enviar</button>
            
        </form>
    </main>
</body>
</html>

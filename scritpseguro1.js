
// Declaramos las constantes con tus códigos SVG para reutilizarlas limpiamente en JavaScript
const iconCheck = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-all" viewBox="0 0 16 16"><path d="M8.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L2.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093L8.95 4.992zm-.92 5.14.92.92a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 1 0-1.091-1.028L9.477 9.417l-.485-.486z"/></svg>`;
const iconCross = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/></svg>`;

function bloquearSimbolos(e) {
    const prohibidos = ['"', '>', '#', '$', '%', '&', '/', '(', ')', '=', '?', "'", '\\', ';', ',', '-', '*', '{', '[', '¨', '~', '}', ']', '<', '°', '!', '¡', '^', '|', '¬', ''];
    if (prohibidos.includes(e.key)) {
        e.preventDefault();
        return false;
    }
}

function limpiarCorreo(input) {
    input.value = input.value.replace(/['"<>#\$%\&\/\(\)=\?\\\;\,\-\*\{\}\[\]¨~]/g, '').trim();
}

function mostrarCaja() {
    document.getElementById('cajaRequisitos').style.display = 'block';
}

function ocultarCaja() {
    setTimeout(() => {
     document.getElementById('cajaRequisitos').style.display = 'none';
    }, 200);
}

function validarPassword(password) {
    const reqLargo = document.getElementById('req-largo');
    if (password.length >= 8) {
        reqLargo.innerHTML = iconCheck + " Mínimo 8 caracteres";
        reqLargo.classList.add('valido');
    } else {
        reqLargo.innerHTML = iconCross + " Mínimo 8 caracteres";
        reqLargo.classList.remove('valido');
    }

    const reqMinus = document.getElementById('req-minus');
    if (/[a-z]/.test(password)) {
        reqMinus.innerHTML = iconCheck + " Una letra minúscula";
        reqMinus.classList.add('valido');
    } else {
        reqMinus.innerHTML = iconCross + " Una letra minúscula";
        reqMinus.classList.remove('valido');
    }

    const reqMayus = document.getElementById('req-mayus');
    if (/[A-Z]/.test(password)) {
        reqMayus.innerHTML = iconCheck + " Una letra mayúscula";
        reqMayus.classList.add('valido');
    } else {
        reqMayus.innerHTML = iconCross + " Una letra mayúscula";
        reqMayus.classList.remove('valido');
    }

    const reqNum = document.getElementById('req-num');
    if (/\d/.test(password)) {
        reqNum.innerHTML = iconCheck + " Un número";
        reqNum.classList.add('valido');
    } else {
        reqNum.innerHTML = iconCross + " Un número";
        reqNum.classList.remove('valido');
    }

    const reqEspecial = document.getElementById('req-especial');
    if (/[\W_]/.test(password)) {
        reqEspecial.innerHTML = iconCheck + " Un carácter especial (., *, +, etc.)";
        reqEspecial.classList.add('valido');
    } else {
        reqEspecial.innerHTML = iconCross + " Un carácter especial (., *, +, etc.)";
        reqEspecial.classList.remove('valido');
    }
}

function confirmarEliminarAdmin(email, usuario) {
    if (confirm("¿Estás seguro de que quieres eliminar al administrador '" + usuario + "' (" + email + ")?")) {
        window.location.href = "agregar.php?eliminar_id=" + encodeURIComponent(email);
    }
}
   
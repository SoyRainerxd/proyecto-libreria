// Validación básica del formulario de contacto (lado del cliente)
document.addEventListener('DOMContentLoaded', function () {
    const formulario = document.getElementById('formContacto');

    if (formulario) {
        formulario.addEventListener('submit', function (evento) {
            let esValido = true;

            const campos = formulario.querySelectorAll('[required]');
            campos.forEach(function (campo) {
                if (campo.value.trim() === '') {
                    campo.classList.add('is-invalid');
                    esValido = false;
                } else {
                    campo.classList.remove('is-invalid');
                }
            });

            const correo = document.getElementById('correo');
            const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (correo && !regexCorreo.test(correo.value.trim())) {
                correo.classList.add('is-invalid');
                esValido = false;
            }

            if (!esValido) {
                evento.preventDefault();
            }
        });

        // Quitar el estado de error al escribir
        formulario.querySelectorAll('input, textarea').forEach(function (campo) {
            campo.addEventListener('input', function () {
                campo.classList.remove('is-invalid');
            });
        });
    }
});

// Validación del formulario de contacto
document.addEventListener('DOMContentLoaded', function() {
    let form = document.getElementById('formContacto');

    if (form) {
        form.addEventListener('submit', function(e) {
            let valido = true;

            // Limpiar errores previos
            document.getElementById('errorNombre').textContent = '';
            document.getElementById('errorCorreo').textContent = '';

            // Validar nombre
            let nombre = document.getElementById('nombre').value.trim();
            if (nombre === '') {
                document.getElementById('errorNombre').textContent = 'El nombre es requerido';
                valido = false;
            } else if (nombre.length < 3) {
                document.getElementById('errorNombre').textContent = 'El nombre debe tener al menos 3 caracteres';
                valido = false;
            }

            // Validar correo
            let correo = document.getElementById('correo').value.trim();
            let regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (correo === '') {
                document.getElementById('errorCorreo').textContent = 'El correo es requerido';
                valido = false;
            } else if (!regexCorreo.test(correo)) {
                document.getElementById('errorCorreo').textContent = 'El formato del correo no es válido';
                valido = false;
            }

            if (!valido) {
                e.preventDefault();
            }
        });
    }
});

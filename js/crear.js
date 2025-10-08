/**
 * JavaScript para la vista de CREAR personas
 * Archivo: crear.js
 */

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formPersona');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Validación del formulario
        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }

        // Recolectar datos del formulario
        const personaData = {
            identificacion: document.getElementById('identificación').value.trim(),
            nombres: document.getElementById('nombres').value.trim(),
            apellidos: document.getElementById('apellidos').value.trim(),
            correo: document.getElementById('correo').value.trim(),
            telefono: document.getElementById('teléfono').value.trim()
        };

        // Validación adicional de email
        if (!Utils.validarEmail(personaData.correo)) {
            Utils.mostrarMensaje('msg', 'warning', 'Por favor, ingresa un correo electrónico válido');
            return;
        }

        const metodo = Utils.obtenerMetodoSeleccionado();
        const btnCrear = document.getElementById('btnCrear');
        const btnTexto = document.getElementById('btnCrearTexto');

        try {
            // Deshabilitar botón y mostrar spinner
            btnTexto.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Creando...';
            btnCrear.disabled = true;

            // Enviar datos
            const resultado = await PersonasAPI.crear(personaData, metodo);

            // Mostrar resultado
            if (resultado && resultado.ok) {
                Utils.mostrarMensaje('msg', 'success', 
                    `✓ ${resultado.mensaje || 'Persona creada exitosamente'} - ID: ${resultado.id} - ${personaData.nombres} ${personaData.apellidos}`);
                
                // Limpiar formulario
                form.reset();
                form.classList.remove('was-validated');
            } else {
                const errorMsg = resultado && resultado.error ? resultado.error : 'Error al crear la persona. Verifica que la identificación y el correo no estén duplicados.';
                Utils.mostrarMensaje('msg', 'danger', errorMsg);
            }
        } catch (error) {
            console.error('Error:', error);
            Utils.mostrarMensaje('msg', 'danger', 'Error de comunicación con el servidor: ' + error.message);
        } finally {
            btnTexto.textContent = '✓ Crear Persona';
            btnCrear.disabled = false;
        }
    });

    // Limpiar validación al hacer reset
    form.addEventListener('reset', () => {
        form.classList.remove('was-validated');
    });
});

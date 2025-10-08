/**
 * Utilidades comunes para el proyecto
 */

const Utils = {
    /**
     * Muestra un mensaje en un elemento con clase alert
     * @param {string} elementId - ID del elemento donde mostrar el mensaje
     * @param {string} tipo - Tipo de alerta (success, danger, warning, info)
     * @param {string} texto - Texto del mensaje
     */
    mostrarMensaje(elementId, tipo, texto) {
        const elemento = document.getElementById(elementId);
        if (!elemento) return;

        elemento.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-warning', 'alert-info');
        elemento.classList.add('alert', `alert-${tipo}`);
        elemento.textContent = texto;

        // Auto-ocultar después de 5 segundos
        setTimeout(() => {
            elemento.classList.add('d-none');
        }, 5000);
    },

    /**
     * Obtiene el método de envío seleccionado (fetch o ajax)
     * @returns {string} - 'fetch' o 'ajax'
     */
    obtenerMetodoSeleccionado() {
        const radios = document.querySelectorAll('input[name="metodoEnvio"]');
        const seleccionado = Array.from(radios).find(r => r.checked);
        return seleccionado ? seleccionado.value : 'fetch';
    },

    /**
     * Formatea una fecha ISO a formato legible
     * @param {string} isoDate - Fecha en formato ISO
     * @returns {string} - Fecha formateada
     */
    formatearFecha(isoDate) {
        if (!isoDate) return '-';
        const fecha = new Date(isoDate);
        return fecha.toLocaleString('es-CO', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit'
        });
    },

    /**
     * Escapa caracteres HTML para prevenir XSS
     * @param {string} texto - Texto a escapar
     * @returns {string} - Texto escapado
     */
    escaparHTML(texto) {
        const div = document.createElement('div');
        div.textContent = texto;
        return div.innerHTML;
    },

    /**
     * Valida un email
     * @param {string} email - Email a validar
     * @returns {boolean}
     */
    validarEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    },

    /**
     * Confirma una acción con el usuario
     * @param {string} mensaje - Mensaje de confirmación
     * @returns {boolean}
     */
    confirmar(mensaje) {
        return confirm(mensaje);
    },

    /**
     * Crea un elemento de carga (spinner)
     * @returns {HTMLElement}
     */
    crearSpinner() {
        const div = document.createElement('div');
        div.className = 'text-center my-3';
        div.innerHTML = `
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
        `;
        return div;
    }
};

/**
 * JavaScript para la vista de ELIMINAR personas
 * Archivo: eliminar.js
 */

document.addEventListener('DOMContentLoaded', () => {
    let personasCache = [];
    let personaAEliminar = null;
    let modal = null;

    // Inicializar modal
    const modalElement = document.getElementById('modalConfirmar');
    if (modalElement) {
        modal = new bootstrap.Modal(modalElement);
    }

    // Cargar personas al iniciar
    cargarPersonas();

    // Event listeners
    document.getElementById('btnRefrescar').addEventListener('click', cargarPersonas);
    document.getElementById('btnConfirmarEliminar').addEventListener('click', confirmarEliminar);
    
    // Búsqueda en tiempo real
    document.getElementById('inputBuscar').addEventListener('input', (e) => {
        const termino = e.target.value.toLowerCase().trim();
        filtrarPersonas(termino);
    });

    /**
     * Carga todas las personas desde el servidor
     */
    async function cargarPersonas() {
        const btnRefrescar = document.getElementById('btnRefrescar');
        const btnTexto = document.getElementById('btnRefrescarTexto');
        const metodo = Utils.obtenerMetodoSeleccionado();
        
        try {
            // Mostrar spinner
            btnTexto.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Cargando...';
            btnRefrescar.disabled = true;

            const resultado = await PersonasAPI.leer(metodo);

            if (resultado.ok) {
                personasCache = resultado.personas || [];
                mostrarPersonas(personasCache);
                document.getElementById('totalRegistros').textContent = personasCache.length;
                
                if (personasCache.length > 0) {
                    Utils.mostrarMensaje('msg', 'info', `Se cargaron ${personasCache.length} personas. Seleccione una para eliminar.`);
                } else {
                    Utils.mostrarMensaje('msg', 'warning', 'No hay personas registradas en la base de datos');
                }
            } else {
                Utils.mostrarMensaje('msg', 'danger', resultado.error || 'Error al cargar personas');
                mostrarPersonas([]);
            }
        } catch (error) {
            console.error('Error:', error);
            Utils.mostrarMensaje('msg', 'danger', 'Error de comunicación con el servidor');
            mostrarPersonas([]);
        } finally {
            btnTexto.textContent = 'Refrescar';
            btnRefrescar.disabled = false;
        }
    }

    /**
     * Muestra las personas en la tabla
     */
    function mostrarPersonas(personas) {
        const tbody = document.getElementById('tablaPersonas');
        
        if (!personas || personas.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No hay personas para mostrar
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = personas.map(p => `
            <tr>
                <td class="text-center">${Utils.escaparHTML(p.id)}</td>
                <td>${Utils.escaparHTML(p.identificacion)}</td>
                <td>${Utils.escaparHTML(p.nombres)}</td>
                <td>${Utils.escaparHTML(p.apellidos)}</td>
                <td>${Utils.escaparHTML(p.correo)}</td>
                <td>${Utils.escaparHTML(p.telefono || '-')}</td>
                <td class="text-center">
                    <button class="btn btn-danger btn-sm" onclick="prepararEliminar(${p.id})" title="Eliminar">
                        🗑️ Eliminar
                    </button>
                </td>
            </tr>
        `).join('');
    }

    /**
     * Filtra personas según término de búsqueda
     */
    function filtrarPersonas(termino) {
        if (!termino) {
            mostrarPersonas(personasCache);
            document.getElementById('totalRegistros').textContent = personasCache.length;
            return;
        }

        const filtradas = personasCache.filter(p => {
            return p.identificacion.toLowerCase().includes(termino) ||
                   p.nombres.toLowerCase().includes(termino) ||
                   p.apellidos.toLowerCase().includes(termino) ||
                   p.correo.toLowerCase().includes(termino);
        });

        mostrarPersonas(filtradas);
        document.getElementById('totalRegistros').textContent = `${filtradas.length} de ${personasCache.length}`;
    }

    /**
     * Prepara la eliminación mostrando el modal de confirmación
     */
    window.prepararEliminar = function(id) {
        personaAEliminar = personasCache.find(p => p.id == id);
        
        if (!personaAEliminar) {
            Utils.mostrarMensaje('msg', 'danger', 'No se encontró la persona seleccionada');
            return;
        }

        // Mostrar detalles de la persona en el modal
        document.getElementById('detallePersona').innerHTML = `
            <table class="table table-sm table-bordered">
                <tr>
                    <th style="width: 140px;">ID:</th>
                    <td>${Utils.escaparHTML(personaAEliminar.id)}</td>
                </tr>
                <tr>
                    <th>Identificación:</th>
                    <td>${Utils.escaparHTML(personaAEliminar.identificacion)}</td>
                </tr>
                <tr>
                    <th>Nombre Completo:</th>
                    <td>${Utils.escaparHTML(personaAEliminar.nombres)} ${Utils.escaparHTML(personaAEliminar.apellidos)}</td>
                </tr>
                <tr>
                    <th>Correo:</th>
                    <td>${Utils.escaparHTML(personaAEliminar.correo)}</td>
                </tr>
            </table>
        `;

        modal.show();
    };

    /**
     * Confirma y ejecuta la eliminación
     */
    async function confirmarEliminar() {
        if (!personaAEliminar) return;

        const btnEliminar = document.getElementById('btnConfirmarEliminar');
        const btnTexto = document.getElementById('btnEliminarTexto');
        const metodo = Utils.obtenerMetodoSeleccionado();

        try {
            // Mostrar spinner
            btnTexto.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Eliminando...';
            btnEliminar.disabled = true;

            const resultado = await PersonasAPI.eliminar(personaAEliminar.id, metodo);

            if (resultado.ok) {
                Utils.mostrarMensaje('msg', 'success', `Persona eliminada correctamente: ${personaAEliminar.nombres} ${personaAEliminar.apellidos} (usando ${metodo.toUpperCase()})`);
                
                // Cerrar modal
                modal.hide();
                
                // Recargar lista
                setTimeout(() => {
                    cargarPersonas();
                }, 1000);
            } else {
                Utils.mostrarMensaje('msg', 'danger', resultado.error || 'Error al eliminar persona');
            }
        } catch (error) {
            console.error('Error:', error);
            Utils.mostrarMensaje('msg', 'danger', 'Error de comunicación con el servidor');
        } finally {
            btnTexto.textContent = 'Eliminar';
            btnEliminar.disabled = false;
            personaAEliminar = null;
        }
    }
});

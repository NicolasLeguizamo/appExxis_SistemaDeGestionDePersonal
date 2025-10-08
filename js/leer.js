/**
 * JavaScript para la vista de LEER personas
 * Archivo: leer.js
 */

document.addEventListener('DOMContentLoaded', () => {
    let personasCache = [];

    // Cargar personas al iniciar
    cargarPersonas();

    // Event listeners
    document.getElementById('btnRefrescar').addEventListener('click', cargarPersonas);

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
                    Utils.mostrarMensaje('msg', 'success', `Se cargaron ${personasCache.length} personas correctamente usando ${metodo.toUpperCase()}`);
                } else {
                    Utils.mostrarMensaje('msg', 'info', 'No hay personas registradas en la base de datos');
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
                <td class="text-center"><small>${Utils.formatearFecha(p.creado_en)}</small></td>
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
});

/**
 * JavaScript para la vista de ACTUALIZAR personas
 * Archivo: actualizar.js
 */

document.addEventListener('DOMContentLoaded', () => {
    
    /**
     * Recolectar datos de la tabla en un arreglo de objetos
     */
    function recolectarDatos() {
        const filas = document.querySelectorAll('#tablaPersonas tbody tr');
        const datos = [];
        
        filas.forEach(tr => {
            const id = Number(tr.querySelector('input[name="id[]"]').value || '0');
            const identificacion = tr.querySelector('input[name="identificacion[]"]').value.trim();
            const nombres = tr.querySelector('input[name="nombres[]"]').value.trim();
            const apellidos = tr.querySelector('input[name="apellidos[]"]').value.trim();
            const correo = tr.querySelector('input[name="correo[]"]').value.trim();
            const telefono = tr.querySelector('input[name="telefono[]"]').value.trim();
            
            // Ignorar filas completamente vacías
            if (!identificacion && !nombres && !apellidos && !correo && !telefono) return;
            
            datos.push({ id, identificacion, nombres, apellidos, correo, telefono });
        });
        
        return datos;
    }

    /**
     * Guardar cambios
     */
    document.getElementById('btnGuardar').addEventListener('click', async () => {
        const datos = recolectarDatos();
        const btnGuardar = document.getElementById('btnGuardar');
        const btnTexto = document.getElementById('btnGuardarTexto');
        
        if (datos.length === 0) {
            Utils.mostrarMensaje('msg', 'warning', 'No hay datos para guardar.');
            return;
        }
        
        // Validación mínima
        for (const p of datos) {
            if (!p.identificacion || !p.nombres || !p.apellidos || !p.correo) {
                Utils.mostrarMensaje('msg', 'warning', 'Completa los campos obligatorios (identificación, nombres, apellidos, correo).');
                return;
            }
            if (!Utils.validarEmail(p.correo)) {
                Utils.mostrarMensaje('msg', 'warning', `El correo "${p.correo}" no es válido.`);
                return;
            }
        }

        const metodo = Utils.obtenerMetodoSeleccionado();

        try {
            // Mostrar spinner
            btnTexto.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Guardando...';
            btnGuardar.disabled = true;

            const resultado = await PersonasAPI.actualizar(datos, metodo);

            if (resultado.ok) {
                Utils.mostrarMensaje('msg', 'success', 
                    `✓ Cambios guardados correctamente usando ${metodo.toUpperCase()}: ${resultado.afectadas} fila(s) afectada(s). Recarga la página para ver los IDs actualizados.`);
                
                // Opcional: recargar después de 3 segundos
                setTimeout(() => {
                    if (confirm('¿Deseas recargar la página para ver los cambios?')) {
                        location.reload();
                    }
                }, 3000);
            } else {
                Utils.mostrarMensaje('msg', 'danger', resultado.error || 'Error al guardar.');
            }
        } catch (e) {
            console.error('Error:', e);
            Utils.mostrarMensaje('msg', 'danger', 'Error de comunicación: ' + (e?.message || e));
        } finally {
            btnTexto.textContent = '💾 Guardar cambios';
            btnGuardar.disabled = false;
        }
    });
});

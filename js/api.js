/**
 * Módulo centralizado para comunicación con el backend
 * Soporta AJAX (XMLHttpRequest) y Fetch API
 */

const API = {
    /**
     * Realiza una petición usando Fetch API
     * @param {string} url - URL del endpoint
     * @param {string} method - Método HTTP (GET, POST, DELETE, etc.)
     * @param {object|null} data - Datos a enviar (se convierte a JSON)
     * @returns {Promise<object>} - Respuesta del servidor
     */
    async fetchRequest(url, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            }
        };

        if (data && method !== 'GET') {
            options.body = JSON.stringify(data);
        }

        // Para GET con parámetros, añadirlos a la URL
        if (data && method === 'GET') {
            const params = new URLSearchParams(data);
            url = `${url}?${params.toString()}`;
        }

        try {
            const response = await fetch(url, options);
            const result = await response.json();
            return result;
        } catch (error) {
            console.error('Error en fetchRequest:', error);
            throw error;
        }
    },

    /**
     * Realiza una petición usando XMLHttpRequest (AJAX clásico)
     * @param {string} url - URL del endpoint
     * @param {string} method - Método HTTP (GET, POST, DELETE, etc.)
     * @param {object|null} data - Datos a enviar
     * @returns {Promise<object>} - Respuesta del servidor
     */
    ajaxRequest(url, method = 'GET', data = null) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            
            // Para GET con parámetros, añadirlos a la URL
            if (data && method === 'GET') {
                const jsonString = JSON.stringify(data);
                url = `${url}?jsn=${encodeURIComponent(jsonString)}`;
            }

            xhr.open(method, url, true);
            xhr.setRequestHeader('Content-Type', 'application/json');

            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        resolve(response);
                    } catch (e) {
                        reject(new Error('Error al parsear respuesta JSON'));
                    }
                } else {
                    reject(new Error(`Error HTTP: ${xhr.status}`));
                }
            };

            xhr.onerror = function() {
                reject(new Error('Error de red'));
            };

            // Para POST/DELETE, enviar datos en el body
            if (data && method !== 'GET') {
                xhr.send(JSON.stringify(data));
            } else {
                xhr.send();
            }
        });
    },

    /**
     * Envía una petición usando el método seleccionado
     * @param {string} url - URL del endpoint
     * @param {string} method - Método HTTP
     * @param {object|null} data - Datos a enviar
     * @param {string} requestMethod - 'fetch' o 'ajax'
     * @returns {Promise<object>} - Respuesta del servidor
     */
    async request(url, method = 'GET', data = null, requestMethod = 'fetch') {
        if (requestMethod === 'ajax') {
            return this.ajaxRequest(url, method, data);
        } else {
            return this.fetchRequest(url, method, data);
        }
    }
};

// Funciones específicas para operaciones CRUD
const PersonasAPI = {
    /**
     * Crear una nueva persona
     */
    async crear(personaData, metodo = 'fetch') {
        const url = metodo === 'ajax' ? 'procesarAJAX.php' : 'procesarFETCH.php';
        return API.request(url, metodo === 'ajax' ? 'GET' : 'POST', personaData, metodo);
    },

    /**
     * Leer todas las personas
     */
    async leer(metodo = 'fetch') {
        return API.request('api_leer.php', 'GET', null, metodo);
    },

    /**
     * Actualizar personas (masivo)
     */
    async actualizar(personas, metodo = 'fetch') {
        return API.request('guardar_personas.php', metodo === 'ajax' ? 'GET' : 'POST', { personas }, metodo);
    },

    /**
     * Eliminar una persona por ID
     */
    async eliminar(id, metodo = 'fetch') {
        return API.request('api_eliminar.php', metodo === 'ajax' ? 'GET' : 'POST', { id }, metodo);
    },

    /**
     * Obtener una persona por ID
     */
    async obtenerPorId(id, metodo = 'fetch') {
        return API.request('api_leer.php', 'GET', { id }, metodo);
    }
};

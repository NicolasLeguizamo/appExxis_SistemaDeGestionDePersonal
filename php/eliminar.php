<!DOCTYPE html>
<html lang="es-CO">
<head>
    <meta charset="UTF-8"/>
    <title>Eliminar Personas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="stylesheet" href="/css/bootstrap.min.css"/>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Eliminar Personas</h1>
        <a href="/index.html" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Listado de Personas</span>
            <div class="d-flex align-items-center gap-3">
                <!-- Selector de método -->
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="metodoEnvio" id="metodoFetch" value="fetch" checked>
                    <label class="form-check-label" for="metodoFetch">Usar Fetch</label>
                </div>
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="metodoEnvio" id="metodoAjax" value="ajax">
                    <label class="form-check-label" for="metodoAjax">Usar AJAX</label>
                </div>
                <button class="btn btn-primary btn-sm" id="btnRefrescar">
                    <span id="btnRefrescarTexto">Refrescar</span>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="alert d-none" id="msg"></div>
            
            <!-- Búsqueda -->
            <div class="mb-3">
                <input type="text" class="form-control" id="inputBuscar" placeholder="Buscar por nombre, apellido, identificación o correo...">
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle mb-0">
                    <thead class="table-danger">
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th style="width: 150px;">Identificación</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Correo</th>
                        <th style="width: 140px;">Teléfono</th>
                        <th style="width: 120px;" class="text-center">Acciones</th>
                    </tr>
                    </thead>
                    <tbody id="tablaPersonas">
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Cargando datos...
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <small class="text-muted">Total de registros: <strong id="totalRegistros">0</strong></small>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación -->
<div class="modal fade" id="modalConfirmar" tabindex="-1" aria-labelledby="modalConfirmarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalConfirmarLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea eliminar esta persona?</p>
                <div class="alert alert-warning">
                    <strong>Advertencia:</strong> Esta acción no se puede deshacer.
                </div>
                <div id="detallePersona"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">
                    <span id="btnEliminarTexto">Eliminar</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="/js/bootstrap.bundle.min.js"></script>
<script src="/js/utils.js"></script>
<script src="/js/api.js"></script>
<script src="/js/eliminar.js"></script>
</body>
</html>
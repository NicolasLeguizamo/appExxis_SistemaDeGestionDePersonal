<!DOCTYPE html>
<html lang="es-CO">
<head>
    <meta charset="UTF-8"/>
    <title>Crear Persona</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="stylesheet" href="/css/bootstrap.min.css"/>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Crear Persona</h1>
        <a href="/index.html" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            Formulario de Nueva Persona
        </div>
        <div class="card-body">
            <form id="formPersona" novalidate>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="identificación" class="form-label">Identificación <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="identificación" name="identificación" maxlength="20"
                               required placeholder="Ej: 1234567890"/>
                        <div class="invalid-feedback">La identificación es obligatoria.</div>
                    </div>
                    <div class="col-md-4">
                        <label for="nombres" class="form-label">Nombres <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nombres" name="nombres" maxlength="100" required
                               placeholder="Ej: Juan Carlos"/>
                        <div class="invalid-feedback">Los nombres son obligatorios.</div>
                    </div>
                    <div class="col-md-4">
                        <label for="apellidos" class="form-label">Apellidos <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="apellidos" name="apellidos" maxlength="100"
                               required placeholder="Ej: Pérez García"/>
                        <div class="invalid-feedback">Los apellidos son obligatorios.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="correo" class="form-label">Correo <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="correo" name="correo" maxlength="150" required
                               placeholder="Ej: correo@ejemplo.com"/>
                        <div class="invalid-feedback">Ingresa un correo válido.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="teléfono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="teléfono" name="teléfono" maxlength="30"
                               placeholder="Ej: 3001234567"/>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 mt-4">
                    <button type="submit" class="btn btn-success" id="btnCrear">
                        <span id="btnCrearTexto">✓ Crear Persona</span>
                    </button>
                    <button type="reset" class="btn btn-outline-secondary">Limpiar</button>

                    <div class="ms-auto d-flex align-items-center gap-2">
                        <!-- Selector de método -->
                        <small class="text-muted">Método:</small>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="metodoEnvio" id="metodoFetch" value="fetch"
                                   checked/>
                            <label class="form-check-label" for="metodoFetch">Fetch</label>
                        </div>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="metodoEnvio" id="metodoAjax" value="ajax"/>
                            <label class="form-check-label" for="metodoAjax">AJAX</label>
                        </div>
                    </div>
                </div>
            </form>

            <div class="alert mt-3 d-none" id="msg"></div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="/js/bootstrap.bundle.min.js"></script>
<script src="/js/utils.js"></script>
<script src="/js/api.js"></script>
<script src="/js/crear.js"></script>
</body>
</html>
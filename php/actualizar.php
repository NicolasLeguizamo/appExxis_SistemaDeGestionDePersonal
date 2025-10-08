<?php
require_once __DIR__ . '/link.php';

// Cargar todas las personas
$personas = [];
$res = $link->query("SELECT id, identificacion, nombres, apellidos, correo, telefono FROM personas ORDER BY apellidos, nombres");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $personas[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es-CO">
<head>
    <meta charset="UTF-8"/>
    <title>Actualizar Personas - Edición Masiva</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="stylesheet" href="/css/bootstrap.min.css"/>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Actualizar Personas</h1>
        <a href="/index.html" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Edición Masiva de Personas</span>
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-warning text-dark" id="btnGuardar">
                    <span id="btnGuardarTexto">💾 Guardar cambios</span>
                </button>
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="metodoEnvio" id="metodoFetch" value="fetch" checked>
                    <label class="form-check-label" for="metodoFetch">Fetch</label>
                </div>
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="radio" name="metodoEnvio" id="metodoAjax" value="ajax">
                    <label class="form-check-label" for="metodoAjax">AJAX</label>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="alert d-none mb-3" id="msg"></div>
            
            <div class="alert alert-info">
                <strong>Instrucciones:</strong>
                <ul class="mb-0">
                    <li>Modifica los campos que desees actualizar en las filas existentes</li>
                    <li>La última fila vacía permite crear una nueva persona</li>
                    <li>Los campos con <span class="text-danger">*</span> son obligatorios</li>
                </ul>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0" id="tablaPersonas">
                    <thead class="table-warning">
                    <tr>
                        <th style="min-width:140px;">Identificación <span class="text-danger">*</span></th>
                        <th style="min-width:180px;">Nombres <span class="text-danger">*</span></th>
                        <th style="min-width:180px;">Apellidos <span class="text-danger">*</span></th>
                        <th style="min-width:220px;">Correo <span class="text-danger">*</span></th>
                        <th style="min-width:140px;">Teléfono</th>
                        <th style="width: 100px;" class="text-center">Estado</th>
                    </tr>
                    </thead>
                        <tbody>
                        <?php foreach ($personas as $p): ?>
                            <tr>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="identificacion[]" 
                                           value="<?php echo htmlspecialchars($p['identificacion']); ?>" required>
                                    <input type="hidden" name="id[]" value="<?php echo (int)$p['id']; ?>">
                                </td>
                                <td><input type="text" class="form-control form-control-sm" name="nombres[]" 
                                           value="<?php echo htmlspecialchars($p['nombres']); ?>" required></td>
                                <td><input type="text" class="form-control form-control-sm" name="apellidos[]" 
                                           value="<?php echo htmlspecialchars($p['apellidos']); ?>" required></td>
                                <td><input type="email" class="form-control form-control-sm" name="correo[]" 
                                           value="<?php echo htmlspecialchars($p['correo']); ?>" required></td>
                                <td><input type="text" class="form-control form-control-sm" name="telefono[]" 
                                           value="<?php echo htmlspecialchars($p['telefono'] ?? ''); ?>"></td>
                                <td class="text-center"><small class="badge bg-secondary">Existente</small></td>
                            </tr>
                        <?php endforeach; ?>
                        <!-- Fila vacía para crear nueva persona -->
                        <tr class="table-success">
                            <td>
                                <input type="text" class="form-control form-control-sm" name="identificacion[]" 
                                       value="" placeholder="Nueva identificación">
                                <input type="hidden" name="id[]" value="0">
                            </td>
                            <td><input type="text" class="form-control form-control-sm" name="nombres[]" 
                                       value="" placeholder="Nombres"></td>
                            <td><input type="text" class="form-control form-control-sm" name="apellidos[]" 
                                       value="" placeholder="Apellidos"></td>
                            <td><input type="email" class="form-control form-control-sm" name="correo[]" 
                                       value="" placeholder="correo@dominio.com"></td>
                            <td><input type="text" class="form-control form-control-sm" name="telefono[]" 
                                       value="" placeholder="Teléfono"></td>
                            <td class="text-center"><small class="badge bg-success">Nueva</small></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<script src="/js/bootstrap.bundle.min.js"></script>
<script src="/js/utils.js"></script>
<script src="/js/api.js"></script>
<script src="/js/actualizar.js"></script>
</body>
</html>
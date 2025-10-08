<?php
require_once __DIR__ . '/link.php';
header('Content-Type: application/json; charset=utf-8');

// Obtener payload tanto por POST (JSON) como por GET (param jsn=...)
$payload = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input');
    if ($raw !== false && $raw !== '') {
        $payload = json_decode($raw, true);
    }
} elseif (isset($_GET['jsn'])) {
    $payload = json_decode($_GET['jsn'], true);
}

if (!$payload || !isset($payload['personas']) || !is_array($payload['personas'])) {
    echo json_encode(['ok' => false, 'error' => 'Payload inválido']);
    exit;
}

$personas = $payload['personas'];
$afectadas = 0;

// Preparar sentencias para INSERT y UPDATE usando identificacion como clave única
// Upsert manual: intentar UPDATE por id si viene, sino UPDATE por identificacion, y si no afecta filas => INSERT
$insert = $link->prepare("INSERT INTO personas (identificacion, nombres, apellidos, correo, telefono) VALUES (?, ?, ?, ?, ?)");
$updateById = $link->prepare("UPDATE personas SET identificacion = ?, nombres = ?, apellidos = ?, correo = ?, telefono = ? WHERE id = ?");
$updateByIdent = $link->prepare("UPDATE personas SET nombres = ?, apellidos = ?, correo = ?, telefono = ? WHERE identificacion = ?");

if (!$insert || !$updateById || !$updateByIdent) {
    echo json_encode(['ok' => false, 'error' => 'Error al preparar sentencias']);
    exit;
}

foreach ($personas as $p) {
    $id = isset($p['id']) ? (int)$p['id'] : 0;
    $ident = trim($p['identificacion'] ?? '');
    $nombres = trim($p['nombres'] ?? '');
    $apellidos = trim($p['apellidos'] ?? '');
    $correo = trim($p['correo'] ?? '');
    $telefono = trim($p['telefono'] ?? '');

    if ($ident === '' || $nombres === '' || $apellidos === '' || $correo === '') {
        continue; // saltar filas incompletas
    }

    if ($id > 0) {
        $updateById->bind_param('sssssi', $ident, $nombres, $apellidos, $correo, $telefono, $id);
        $updateById->execute();
        if ($updateById->errno === 0 && $updateById->affected_rows >= 0) {
            $afectadas += max(0, $updateById->affected_rows);
            continue;
        }
    }

    // Intentar actualizar por identificación
    $updateByIdent->bind_param('sssss', $nombres, $apellidos, $correo, $telefono, $ident);
    $updateByIdent->execute();

    if ($updateByIdent->errno === 0 && $updateByIdent->affected_rows > 0) {
        $afectadas += $updateByIdent->affected_rows;
        continue;
    }

    // Insertar si no existe
    $insert->bind_param('sssss', $ident, $nombres, $apellidos, $correo, $telefono);
    $insert->execute();

    if ($insert->errno === 0) {
        $afectadas += 1;
    } else {
        // Conflictos de UNIQUE (identificacion/correo) u otros errores
        // Puedes acumular errores si deseas retornarlos
    }
}

echo json_encode(['ok' => true, 'afectadas' => $afectadas]);
<?php
/**
 * Procesar creación de persona usando Fetch API
 * Recibe datos JSON por POST en el body
 * REFACTORIZADO: Ahora usa prepared statements para seguridad
 */

require_once 'link.php';
header('Content-Type: application/json; charset=utf-8');

try {
    // Obtener y decodificar JSON del body
    $json_string = file_get_contents('php://input');
    $datos_usuario = json_decode($json_string, true);
    
    if (json_last_error() !== JSON_ERROR_NONE || $datos_usuario === null) {
        echo json_encode([
            'ok' => false,
            'error' => 'Error al procesar los datos JSON'
        ]);
        exit;
    }

    // Extraer datos
    $identificacion = trim($datos_usuario['identificacion'] ?? '');
    $nombres = trim($datos_usuario['nombres'] ?? '');
    $apellidos = trim($datos_usuario['apellidos'] ?? '');
    $correo = trim($datos_usuario['correo'] ?? '');
    $telefono = trim($datos_usuario['telefono'] ?? '');

    // Validación básica
    if (empty($identificacion) || empty($nombres) || empty($apellidos) || empty($correo)) {
        echo json_encode([
            'ok' => false,
            'error' => 'Todos los campos obligatorios deben completarse'
        ]);
        exit;
    }

    // Usar prepared statement para prevenir SQL injection
    $stmt = $link->prepare("INSERT INTO personas (identificacion, nombres, apellidos, correo, telefono) VALUES (?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        echo json_encode([
            'ok' => false,
            'error' => 'Error al preparar la consulta: ' . $link->error
        ]);
        exit;
    }

    $stmt->bind_param('sssss', $identificacion, $nombres, $apellidos, $correo, $telefono);
    
    if ($stmt->execute()) {
        $id_insertado = $stmt->insert_id;
        echo json_encode([
            'ok' => true,
            'mensaje' => 'Persona creada exitosamente usando Fetch',
            'id' => $id_insertado,
            'persona' => [
                'identificacion' => $identificacion,
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'correo' => $correo,
                'telefono' => $telefono
            ]
        ]);
    } else {
        echo json_encode([
            'ok' => false,
            'error' => 'Error al insertar: ' . $stmt->error
        ]);
    }

    $stmt->close();
    $link->close();
    
} catch (Exception $e) {
    echo json_encode([
        'ok' => false,
        'error' => 'Error del servidor: ' . $e->getMessage()
    ]);
}

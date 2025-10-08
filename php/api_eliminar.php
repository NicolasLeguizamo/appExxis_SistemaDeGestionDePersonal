<?php
/**
 * API para eliminar personas
 * Acepta el ID de la persona a eliminar
 * Soporta tanto GET (con jsn) como POST (JSON)
 */

require_once __DIR__ . '/link.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $id = null;
    
    // Obtener ID desde GET o POST
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['jsn'])) {
        $payload = json_decode($_GET['jsn'], true);
        $id = isset($payload['id']) ? (int)$payload['id'] : null;
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $raw = file_get_contents('php://input');
        if ($raw !== false && $raw !== '') {
            $payload = json_decode($raw, true);
            $id = isset($payload['id']) ? (int)$payload['id'] : null;
        }
    }
    
    if (!$id || $id <= 0) {
        echo json_encode([
            'ok' => false,
            'error' => 'ID de persona inválido'
        ]);
        exit;
    }
    
    // Verificar que la persona existe antes de eliminar
    $stmt = $link->prepare("SELECT id, nombres, apellidos FROM personas WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'ok' => false,
            'error' => 'Persona no encontrada'
        ]);
        $stmt->close();
        $link->close();
        exit;
    }
    
    $persona = $result->fetch_assoc();
    $stmt->close();
    
    // Eliminar la persona
    $stmt = $link->prepare("DELETE FROM personas WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    if ($stmt->errno === 0) {
        echo json_encode([
            'ok' => true,
            'mensaje' => 'Persona eliminada correctamente',
            'persona' => $persona
        ]);
    } else {
        echo json_encode([
            'ok' => false,
            'error' => 'Error al eliminar: ' . $stmt->error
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

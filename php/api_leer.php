<?php
/**
 * API para leer personas
 * Soporta dos modos:
 * - Sin parámetros: retorna todas las personas
 * - Con parámetro id: retorna una persona específica
 */

require_once __DIR__ . '/link.php';
header('Content-Type: application/json; charset=utf-8');

try {
    // Obtener parámetros tanto por GET como por POST (JSON)
    $id = null;
    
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

    // Si hay un ID específico, buscar esa persona
    if ($id !== null && $id > 0) {
        $stmt = $link->prepare("SELECT id, identificacion, nombres, apellidos, correo, telefono, creado_en, actualizado_en FROM personas WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            echo json_encode([
                'ok' => true,
                'persona' => $row
            ]);
        } else {
            echo json_encode([
                'ok' => false,
                'error' => 'Persona no encontrada'
            ]);
        }
        $stmt->close();
    } else {
        // Retornar todas las personas
        $result = $link->query("SELECT id, identificacion, nombres, apellidos, correo, telefono, creado_en, actualizado_en FROM personas ORDER BY apellidos, nombres");
        
        $personas = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $personas[] = $row;
            }
        }
        
        echo json_encode([
            'ok' => true,
            'personas' => $personas,
            'total' => count($personas)
        ]);
    }
    
    $link->close();
} catch (Exception $e) {
    echo json_encode([
        'ok' => false,
        'error' => 'Error del servidor: ' . $e->getMessage()
    ]);
}

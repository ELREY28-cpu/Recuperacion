<?php
/**
 * API Endpoint - Generador de Nombres
 * POST /public/api/names.php
 */

header('Content-Type: application/json; charset=utf-8');

try {
    // Incluir clases
    require_once __DIR__ . '/../../src/Config.php';
    require_once __DIR__ . '/../../src/Database.php';
    require_once __DIR__ . '/../../src/NameGenerator.php';

    // Inicializar configuración
    Config::getInstance();

    // Leer entrada
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = $_POST;
    }

    $letter = isset($input['letter']) ? $input['letter'] : '';
    $save = isset($input['save']) ? (bool)$input['save'] : true;
    $gender = isset($input['gender']) ? $input['gender'] : 'any';

    // Generar nombres
    $generator = new NameGenerator();
    $results = $generator->generate($letter, $save, $gender);

    // Respuesta exitosa
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'count' => count($results),
        'results' => $results,
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Respuesta con error
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}

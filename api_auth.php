<?php
// api_auth.php — Validación y sanitización de peticiones

/**
 * Verifica que el método HTTP recibido coincida con el esperado.
 */
function verificarMetodo(string $metodoEsperado): void {
    if ($_SERVER['REQUEST_METHOD'] !== strtoupper($metodoEsperado)) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(405);
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'Método no permitido. Se esperaba: ' . strtoupper($metodoEsperado)
        ]);
        exit;
    }
}

/**
 * Decodifica el body JSON de la petición y lo devuelve como array asociativo.
 */
function obtenerBodyJson(): array {
    $raw  = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(400);
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'JSON inválido en el cuerpo de la petición.'
        ]);
        exit;
    }
    return $data ?? [];
}

/**
 * Verifica que los campos requeridos estén presentes y no vacíos.
 */
function validarCampos(array $data, array $camposRequeridos): void {
    $faltantes = [];
    foreach ($camposRequeridos as $campo) {
        if (!isset($data[$campo]) || trim((string)$data[$campo]) === '') {
            $faltantes[] = $campo;
        }
    }
    if (!empty($faltantes)) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(422);
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'Campos requeridos faltantes o vacíos: ' . implode(', ', $faltantes)
        ]);
        exit;
    }
}

/**
 * Limpia un valor de texto para evitar XSS básico.
 */
function limpiar(string $valor): string {
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}

/**
 * Devuelve los headers CORS + Content-Type para que el cliente pueda consumir la API.
 * IMPORTANTE: este header debe enviarse ANTES de cualquier echo/print.
 */
function setCorsHeaders(): void {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

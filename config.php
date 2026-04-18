<?php
// config.php — Configuración de conexión a la base de datos

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');       // Cambia si tu usuario es distinto
define('DB_PASS', '');           // Cambia si tienes contraseña
define('DB_NAME', 'utcam');
define('DB_PORT', 3306);

define('API_URL', 'http://localhost/Zabala/API_5A/servidor.php');

function conectar(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'Error de conexión: ' . $conn->connect_error
        ]);
        exit;
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

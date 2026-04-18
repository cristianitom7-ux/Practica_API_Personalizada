<?php
// servidor.php — API REST para la tabla `alumnos` (base de datos: utcam)

require_once 'config.php';
require_once 'api_auth.php';

header('Content-Type: application/json; charset=utf-8');
setCorsHeaders();

// ─── Router ────────────────────────────────────────────────────────────────────
$metodo = $_SERVER['REQUEST_METHOD'];
$accion = $_GET['accion'] ?? '';   // ?accion=listar | registrar | actualizar | eliminar

switch ($accion) {

    // ── GET  ?accion=listar ────────────────────────────────────────────────────
    case 'listar':
        verificarMetodo('GET');
        listarAlumnos();
        break;

    // ── GET  ?accion=buscar&matricula=XXXX ────────────────────────────────────
    case 'buscar':
        verificarMetodo('GET');
        $matricula = isset($_GET['matricula']) ? (int)$_GET['matricula'] : 0;
        if ($matricula === 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'mensaje' => 'Parámetro matricula requerido.']);
            break;
        }
        buscarAlumno($matricula);
        break;

    // ── POST ?accion=registrar ─────────────────────────────────────────────────
    case 'registrar':
        verificarMetodo('POST');
        $data = obtenerBodyJson();
        validarCampos($data, ['matricula', 'nombre', 'apaterno', 'amaterno', 'fecha_nacimiento']);
        registrarAlumno($data);
        break;

    // ── PUT  ?accion=actualizar ────────────────────────────────────────────────
    case 'actualizar':
        verificarMetodo('PUT');
        $data = obtenerBodyJson();
        validarCampos($data, ['matricula', 'nombre', 'apaterno', 'amaterno', 'fecha_nacimiento']);
        actualizarAlumno($data);
        break;

    // ── DELETE ?accion=eliminar&matricula=XXXX ────────────────────────────────
    case 'eliminar':
        verificarMetodo('DELETE');
        $matricula = isset($_GET['matricula']) ? (int)$_GET['matricula'] : 0;
        if ($matricula === 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'mensaje' => 'Parámetro matricula requerido.']);
            break;
        }
        eliminarAlumno($matricula);
        break;

    default:
        http_response_code(400);
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'Acción no reconocida. Use: listar | buscar | registrar | actualizar | eliminar'
        ]);
        break;
}

// ─── Funciones de negocio ──────────────────────────────────────────────────────

function listarAlumnos(): void {
    $conn = conectar();
    $result = $conn->query("SELECT * FROM alumnos ORDER BY matricula ASC");
    $alumnos = [];
    while ($fila = $result->fetch_assoc()) {
        $alumnos[] = $fila;
    }
    $conn->close();
    echo json_encode(['ok' => true, 'total' => count($alumnos), 'alumnos' => $alumnos]);
}

function buscarAlumno(int $matricula): void {
    $conn  = conectar();
    $stmt  = $conn->prepare("SELECT * FROM alumnos WHERE matricula = ?");
    $stmt->bind_param('i', $matricula);
    $stmt->execute();
    $fila  = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();

    if (!$fila) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'mensaje' => 'Alumno no encontrado.']);
        return;
    }
    echo json_encode(['ok' => true, 'alumno' => $fila]);
}

function registrarAlumno(array $data): void {
    $conn = conectar();

    // Verificar si la matrícula ya existe
    $check = $conn->prepare("SELECT matricula FROM alumnos WHERE matricula = ?");
    $check->bind_param('i', $data['matricula']);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->close();
        $conn->close();
        http_response_code(409);
        echo json_encode(['ok' => false, 'mensaje' => 'La matrícula ya está registrada.']);
        return;
    }
    $check->close();

    $stmt = $conn->prepare(
        "INSERT INTO alumnos (matricula, nombre, apaterno, amaterno, fecha_nacimiento, status)
         VALUES (?, ?, ?, ?, ?, 1)"
    );
    $matricula        = (int)$data['matricula'];
    $nombre           = limpiar($data['nombre']);
    $apaterno         = limpiar($data['apaterno']);
    $amaterno         = limpiar($data['amaterno']);
    $fecha_nacimiento = limpiar($data['fecha_nacimiento']);

    $stmt->bind_param('issss', $matricula, $nombre, $apaterno, $amaterno, $fecha_nacimiento);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['ok' => true, 'mensaje' => 'Alumno registrado correctamente.', 'matricula' => $matricula]);
    } else {
        http_response_code(500);
        echo json_encode(['ok' => false, 'mensaje' => 'Error al registrar: ' . $stmt->error]);
    }
    $stmt->close();
    $conn->close();
}

function actualizarAlumno(array $data): void {
    $conn = conectar();
    $stmt = $conn->prepare(
        "UPDATE alumnos SET nombre=?, apaterno=?, amaterno=?, fecha_nacimiento=?
         WHERE matricula=?"
    );
    $matricula        = (int)$data['matricula'];
    $nombre           = limpiar($data['nombre']);
    $apaterno         = limpiar($data['apaterno']);
    $amaterno         = limpiar($data['amaterno']);
    $fecha_nacimiento = limpiar($data['fecha_nacimiento']);

    $stmt->bind_param('ssssi', $nombre, $apaterno, $amaterno, $fecha_nacimiento, $matricula);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo json_encode(['ok' => true, 'mensaje' => 'Alumno actualizado correctamente.']);
    } elseif ($stmt->affected_rows === 0) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'mensaje' => 'Alumno no encontrado o sin cambios.']);
    } else {
        http_response_code(500);
        echo json_encode(['ok' => false, 'mensaje' => 'Error al actualizar: ' . $stmt->error]);
    }
    $stmt->close();
    $conn->close();
}

function eliminarAlumno(int $matricula): void {
    $conn = conectar();
    $stmt = $conn->prepare("DELETE FROM alumnos WHERE matricula = ?");
    $stmt->bind_param('i', $matricula);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo json_encode(['ok' => true, 'mensaje' => 'Alumno eliminado correctamente.']);
    } elseif ($stmt->affected_rows === 0) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'mensaje' => 'Alumno no encontrado.']);
    } else {
        http_response_code(500);
        echo json_encode(['ok' => false, 'mensaje' => 'Error al eliminar: ' . $stmt->error]);
    }
    $stmt->close();
    $conn->close();
}

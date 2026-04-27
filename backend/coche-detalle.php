<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    echo json_encode([
        'error' => 'ID no válido'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM coches WHERE id = :id LIMIT 1");
    $stmt->execute([
        ':id' => $id
    ]);

    $coche = $stmt->fetch();

    if (!$coche) {
        http_response_code(404);
        echo json_encode([
            'error' => 'Coche no encontrado'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode($coche, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error interno del servidor'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
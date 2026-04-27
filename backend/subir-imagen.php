<?php

header('Content-Type: application/json; charset=utf-8');

if (!isset($_FILES['imagen'])) {
    http_response_code(400);
    echo json_encode(['error' => 'No se ha enviado imagen']);
    exit;
}

$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
$file = $_FILES['imagen'];

if (!in_array($file['type'], $allowedTypes, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Formato no permitido']);
    exit;
}

$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$fileName = uniqid('coche_', true) . '.' . $extension;
$targetPath = '../uploads/coches/' . $fileName;

if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al subir imagen']);
    exit;
}

echo json_encode([
    'success' => true,
    'url' => 'uploads/coches/' . $fileName
], JSON_UNESCAPED_UNICODE);

<?php

header('Content-Type: text/plain; charset=utf-8');

$host = 'qaqk215.nexomotorsimport.com';
$dbname = 'qaqk215';
$user = 'qaqk215';
$password = '522718KiKaLuNa$';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error de conexión con la base de datos'
    ]);
    exit;
}
<?php

header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

$sql = "SELECT * FROM coches ORDER BY creado_en DESC";
$stmt = $pdo->query($sql);

echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);

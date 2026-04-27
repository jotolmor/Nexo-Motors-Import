<?php

require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('ID no válido');
}

$stmt = $pdo->prepare("DELETE FROM coches WHERE id = :id");
$stmt->execute([':id' => $id]);

header('Location: ../admin/coches.php');
exit;

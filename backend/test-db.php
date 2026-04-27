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
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    echo "Conexión correcta con MySQL";
} catch (PDOException $e) {
    echo "ERROR MYSQL:\n";
    echo $e->getMessage();
}
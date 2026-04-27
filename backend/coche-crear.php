<?php

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}

function subirImagen(): string
{
    if (empty($_FILES['imagen']['name'])) {
        exit('Imagen obligatoria');
    }

    $file = $_FILES['imagen'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    if (!in_array($file['type'], $allowedTypes, true)) {
        exit('Formato de imagen no permitido');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        exit('La imagen supera los 5MB');
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $fileName = uniqid('coche_', true) . '.' . $extension;
    $targetPath = '../uploads/coches/' . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        exit('Error al subir la imagen');
    }

    return 'uploads/coches/' . $fileName;
}

$imagenUrl = subirImagen();

$sql = "INSERT INTO coches (
    imagen_url, marca, modelo, variante, fecha_primera_matriculacion,
    kilometros, potencia, cilindrada, combustible, transmision,
    emisiones, precio, iva_deducible, estado, pais_origen, descripcion
) VALUES (
    :imagen_url, :marca, :modelo, :variante, :fecha_primera_matriculacion,
    :kilometros, :potencia, :cilindrada, :combustible, :transmision,
    :emisiones, :precio, :iva_deducible, :estado, :pais_origen, :descripcion
)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':imagen_url' => $imagenUrl,
    ':marca' => $_POST['marca'],
    ':modelo' => $_POST['modelo'],
    ':variante' => $_POST['variante'] ?? null,
    ':fecha_primera_matriculacion' => $_POST['fecha_primera_matriculacion'] ?: null,
    ':kilometros' => $_POST['kilometros'],
    ':potencia' => $_POST['potencia'] ?: null,
    ':cilindrada' => $_POST['cilindrada'] ?: null,
    ':combustible' => $_POST['combustible'],
    ':transmision' => $_POST['transmision'] ?: null,
    ':emisiones' => $_POST['emisiones'] ?: null,
    ':precio' => $_POST['precio'],
    ':iva_deducible' => isset($_POST['iva_deducible']) ? 1 : 0,
    ':estado' => $_POST['estado'],
    ':pais_origen' => $_POST['pais_origen'] ?? null,
    ':descripcion' => $_POST['descripcion'] ?? null
]);

header('Location: ../admin/coches.php');
exit;

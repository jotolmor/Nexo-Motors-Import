<?php

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('ID no válido');
}

function subirImagenOpcional(string $imagenActual): string
{
    if (empty($_FILES['imagen']['name'])) {
        return $imagenActual;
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

$imagenUrl = subirImagenOpcional($_POST['imagen_actual']);

$sql = "UPDATE coches SET
    imagen_url = :imagen_url,
    marca = :marca,
    modelo = :modelo,
    variante = :variante,
    fecha_primera_matriculacion = :fecha_primera_matriculacion,
    kilometros = :kilometros,
    potencia = :potencia,
    cilindrada = :cilindrada,
    combustible = :combustible,
    transmision = :transmision,
    emisiones = :emisiones,
    precio = :precio,
    iva_deducible = :iva_deducible,
    estado = :estado,
    pais_origen = :pais_origen,
    descripcion = :descripcion
WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id,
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

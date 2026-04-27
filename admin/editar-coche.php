<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../backend/config.php';

session_start();

if (empty($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit('ID no válido');
}

try {
    $stmt = $pdo->prepare("SELECT * FROM coches WHERE id = :id LIMIT 1");
    $stmt->execute([
        ':id' => $id
    ]);

    $coche = $stmt->fetch();

    if (!$coche) {
        exit('Coche no encontrado');
    }

} catch (PDOException $e) {
    exit('Error interno del servidor');
}

$combustibles = [
    'Gasoil',
    'Gasolina',
    'Electrico',
    'Hibrido',
    'Hibrido Enchufable'
];

$transmisiones = [
    'Manual',
    'Automatico'
];

$estados = [
    'Disponible',
    'Reservado',
    'Vendido'
];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Editar coche | Nexo Motors Import</title>

  <link rel="stylesheet" href="/styles.css">
</head>

<body>

<main class="admin container">
  <header class="admin-header">
    <div>
      <p class="eyebrow">Panel de administración</p>
      <h1>Editar coche</h1>
    </div>

    <a class="button button--dark" href="coches.php">
      Volver al listado
    </a>
  </header>

  <form class="admin-form" action="../backend/coche-editar.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= htmlspecialchars((string) $coche['id'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($coche['imagen_url'], ENT_QUOTES, 'UTF-8') ?>">

    <?php if (!empty($coche['imagen_url'])): ?>
      <div>
        <p><strong>Imagen actual</strong></p>
        <img
          src="/<?= htmlspecialchars($coche['imagen_url'], ENT_QUOTES, 'UTF-8') ?>"
          alt="Imagen actual de <?= htmlspecialchars($coche['marca'] . ' ' . $coche['modelo'], ENT_QUOTES, 'UTF-8') ?>"
          width="240"
        >
      </div>
    <?php endif; ?>

    <label>
      <span>Cambiar imagen</span>
      <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
    </label>

    <label>
      <span>Marca</span>
      <input type="text" name="marca" value="<?= htmlspecialchars($coche['marca'], ENT_QUOTES, 'UTF-8') ?>" required>
    </label>

    <label>
      <span>Modelo</span>
      <input type="text" name="modelo" value="<?= htmlspecialchars($coche['modelo'], ENT_QUOTES, 'UTF-8') ?>" required>
    </label>

    <label>
      <span>Variante</span>
      <input type="text" name="variante" value="<?= htmlspecialchars($coche['variante'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <label>
      <span>Fecha primera matriculación</span>
      <input type="date" name="fecha_primera_matriculacion" value="<?= htmlspecialchars($coche['fecha_primera_matriculacion'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <label>
      <span>Kilómetros</span>
      <input type="number" name="kilometros" min="0" value="<?= htmlspecialchars((string) $coche['kilometros'], ENT_QUOTES, 'UTF-8') ?>" required>
    </label>

    <label>
      <span>Potencia CV</span>
      <input type="number" name="potencia" min="0" value="<?= htmlspecialchars((string) ($coche['potencia'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <label>
      <span>Cilindrada cc</span>
      <input type="number" name="cilindrada" min="0" value="<?= htmlspecialchars((string) ($coche['cilindrada'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <label>
      <span>Combustible</span>
      <select name="combustible" required>
        <?php foreach ($combustibles as $combustible): ?>
          <option value="<?= htmlspecialchars($combustible, ENT_QUOTES, 'UTF-8') ?>" <?= $coche['combustible'] === $combustible ? 'selected' : '' ?>>
            <?= htmlspecialchars($combustible, ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>
      <span>Transmisión</span>
      <select name="transmision">
        <option value="">Seleccionar</option>
        <?php foreach ($transmisiones as $transmision): ?>
          <option value="<?= htmlspecialchars($transmision, ENT_QUOTES, 'UTF-8') ?>" <?= $coche['transmision'] === $transmision ? 'selected' : '' ?>>
            <?= htmlspecialchars($transmision, ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>
      <span>Emisiones g/km</span>
      <input type="number" name="emisiones" min="0" value="<?= htmlspecialchars((string) ($coche['emisiones'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <label>
      <span>Precio</span>
      <input type="number" name="precio" min="0" step="0.01" value="<?= htmlspecialchars((string) $coche['precio'], ENT_QUOTES, 'UTF-8') ?>" required>
    </label>

    <label>
      <span>IVA deducible</span>
      <input type="checkbox" name="iva_deducible" value="1" <?= !empty($coche['iva_deducible']) ? 'checked' : '' ?>>
    </label>

    <label>
      <span>Estado</span>
      <select name="estado" required>
        <?php foreach ($estados as $estado): ?>
          <option value="<?= htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') ?>" <?= $coche['estado'] === $estado ? 'selected' : '' ?>>
            <?= htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>
      <span>País origen</span>
      <input type="text" name="pais_origen" value="<?= htmlspecialchars($coche['pais_origen'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <label>
      <span>Descripción</span>
      <textarea name="descripcion" rows="6"><?= htmlspecialchars($coche['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    </label>

    <button class="button button--primary" type="submit">
      Guardar cambios
    </button>
  </form>
</main>

</body>
</html>
<?php
session_start();

if (empty($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}
require_once '../backend/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('ID no válido');
}

$stmt = $pdo->prepare("SELECT * FROM coches WHERE id = :id");
$stmt->execute([':id' => $id]);
$coche = $stmt->fetch();

if (!$coche) {
    exit('Coche no encontrado');
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar coche</title>
    <link rel="stylesheet" href="/styles.css">
</head>

<body>

    <main class="admin container">
        <h1>Editar coche</h1>

        <form class="admin-form" action="../backend/coche-editar.php" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($coche['id']) ?>">

            <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($coche['imagen_url']) ?>">

            <?php if (!empty($coche['imagen_url'])): ?>
                <img src="../<?= htmlspecialchars($coche['imagen_url']) ?>" alt="Imagen actual del coche" width="180">
            <?php endif; ?>

            <label>
                <span>Cambiar imagen</span>
                <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
            </label>
            <input name="marca" value="<?= htmlspecialchars($coche['marca']) ?>" required>
            <input name="modelo" value="<?= htmlspecialchars($coche['modelo']) ?>" required>
            <input name="variante" value="<?= htmlspecialchars($coche['variante'] ?? '') ?>">
            <input type="date" name="fecha_primera_matriculacion" value="<?= htmlspecialchars($coche['fecha_primera_matriculacion'] ?? '') ?>">
            <input type="number" name="kilometros" value="<?= htmlspecialchars($coche['kilometros']) ?>" required>
            <input type="number" name="potencia" value="<?= htmlspecialchars($coche['potencia'] ?? '') ?>">
            <input type="number" name="cilindrada" value="<?= htmlspecialchars($coche['cilindrada'] ?? '') ?>">

            <select name="combustible" required>
                <?php foreach (['Gasoil', 'Gasolina', 'Eléctrico', 'Hibrido', 'Hibrido Enchufable'] as $option): ?>
                    <option <?= $coche['combustible'] === $option ? 'selected' : '' ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select>

            <select name="transmision">
                <option value="">Transmisión</option>
                <?php foreach (['Manual', 'Automático'] as $option): ?>
                    <option <?= $coche['transmision'] === $option ? 'selected' : '' ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select>

            <input type="number" name="emisiones" value="<?= htmlspecialchars($coche['emisiones'] ?? '') ?>">
            <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($coche['precio']) ?>" required>

            <label>
                <input type="checkbox" name="iva_deducible" <?= $coche['iva_deducible'] ? 'checked' : '' ?>>
                IVA deducible
            </label>

            <select name="estado">
                <?php foreach (['Disponible', 'Reservado', 'Vendido'] as $option): ?>
                    <option <?= $coche['estado'] === $option ? 'selected' : '' ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select>

            <input name="pais_origen" value="<?= htmlspecialchars($coche['pais_origen'] ?? '') ?>">
            <textarea name="descripcion"><?= htmlspecialchars($coche['descripcion'] ?? '') ?></textarea>

            <button class="button button--primary">Guardar cambios</button>
        </form>
    </main>

</body>

</html>
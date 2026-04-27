<?php

require_once __DIR__ . '/auth.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear coche</title>
    <link rel="stylesheet" href="/styles.css">
</head>

<body>

    <main class="admin container">
        <h1>Añadir coche</h1>

        <form class="admin-form" action="../backend/coche-crear.php" method="post">
            <label>
                <span>Imagen del coche</span>
                <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp" required>
            </label>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <input name="marca" placeholder="Marca" required>
            <input name="modelo" placeholder="Modelo" required>
            <input name="variante" placeholder="Variante">
            <input type="date" name="fecha_primera_matriculacion">
            <input type="number" name="kilometros" placeholder="Kilómetros" required>
            <input type="number" name="potencia" placeholder="Potencia CV">
            <input type="number" name="cilindrada" placeholder="Cilindrada">

            <select name="combustible" required>
                <option value="">Combustible</option>
                <option>Gasoil</option>
                <option>Gasolina</option>
                <option>Eléctrico</option>
                <option>Hibrido</option>
                <option>Hibrido Enchufable</option>
            </select>

            <select name="transmision">
                <option value="">Transmisión</option>
                <option>Manual</option>
                <option>Automático</option>
            </select>

            <input type="number" name="emisiones" placeholder="Emisiones">
            <input type="number" step="0.01" name="precio" placeholder="Precio" required>

            <label>
                <input type="checkbox" name="iva_deducible">
                IVA deducible
            </label>

            <select name="estado">
                <option>Disponible</option>
                <option>Reservado</option>
                <option>Vendido</option>
            </select>

            <input name="pais_origen" placeholder="País origen">
            <textarea name="descripcion" placeholder="Descripción"></textarea>

            <button class="button button--primary">Guardar coche</button>
        </form>
    </main>

</body>

</html>
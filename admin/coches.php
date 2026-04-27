<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../backend/config.php';
session_start();

if (empty($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}


$stmt = $pdo->query("SELECT * FROM coches ORDER BY creado_en DESC");
$coches = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Admin | Coches</title>
    <link rel="stylesheet" href="/styles.css">
</head>

<body>

    <main class="admin container">
        <h1>Panel de coches</h1>

        <p>
            <a class="button button--primary" href="crear-coche.php">Añadir coche</a>
        </p>
        <a class="button button--dark" href="logout.php">Cerrar sesión</a>
        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($coches as $coche): ?>
                        <tr>
                            <td><?= htmlspecialchars($coche['id']) ?></td>
                            <td>
                                <img src="../<?= htmlspecialchars($coche['imagen_url']) ?>" alt="" width="80">
                            </td>
                            <td><?= htmlspecialchars($coche['marca']) ?></td>
                            <td><?= htmlspecialchars($coche['modelo']) ?></td>
                            <td><?= number_format($coche['precio'], 2, ',', '.') ?> €</td>
                            <td><?= htmlspecialchars($coche['estado']) ?></td>
                            <td>
                                <a href="editar-coche.php?id=<?= $coche['id'] ?>">Editar</a>
                                |
                                <a href="../backend/coche-eliminar.php?id=<?= $coche['id'] ?>" onclick="return confirm('¿Eliminar coche?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>

</html>
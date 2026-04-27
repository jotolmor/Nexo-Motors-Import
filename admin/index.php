<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../backend/config.php';

session_start();

if (empty($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

$totalStmt = $pdo->query("SELECT COUNT(*) AS total FROM coches");
$total = $totalStmt->fetch()['total'];

$disponiblesStmt = $pdo->query("SELECT COUNT(*) AS total FROM coches WHERE estado = 'Disponible'");
$disponibles = $disponiblesStmt->fetch()['total'];

$reservadosStmt = $pdo->query("SELECT COUNT(*) AS total FROM coches WHERE estado = 'Reservado'");
$reservados = $reservadosStmt->fetch()['total'];

$vendidosStmt = $pdo->query("SELECT COUNT(*) AS total FROM coches WHERE estado = 'Vendido'");
$vendidos = $vendidosStmt->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | nexomotorsimport</title>
    <link rel="stylesheet" href="/styles.css">
</head>

<body>

    <main class="admin container">
        <header class="admin-header">
            <div>
                <p class="eyebrow">Panel de administración</p>
                <h1>nexomotorsimport</h1>
            </div>

            <a class="button button--primary" href="crear-coche.php">
                Añadir coche
            </a>
        </header>

        <section class="admin-dashboard" aria-label="Resumen de vehículos">
            <article class="admin-card">
                <h2>Total coches</h2>
                <p><?= htmlspecialchars($total) ?></p>
            </article>

            <article class="admin-card">
                <h2>Disponibles</h2>
                <p><?= htmlspecialchars($disponibles) ?></p>
            </article>

            <article class="admin-card">
                <h2>Reservados</h2>
                <p><?= htmlspecialchars($reservados) ?></p>
            </article>

            <article class="admin-card">
                <h2>Vendidos</h2>
                <p><?= htmlspecialchars($vendidos) ?></p>
            </article>
        </section>

        <nav class="admin-menu" aria-label="Menú de administración">
            <a class="button button--secondary-dark" href="coches.php">Gestionar coches</a>
            <a class="button button--secondary-dark" href="../index.html">Ver web pública</a>
        </nav>
        <a class="button button--dark" href="logout.php">Cerrar sesión</a>
    </main>

</body>

</html>
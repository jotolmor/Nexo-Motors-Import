<?php

session_start();

$error = '';

$adminUser = 'admin';
$adminPassword = 'CAMBIA_ESTA_CONTRASEÑA_SEGURA';

if (!empty($_SESSION['admin_logged'])) {
    header('Location: index.php');
    exit;
}

if (isset($_GET['expired'])) {
    $error = 'La sesión ha caducado. Vuelve a iniciar sesión.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($user === $adminUser && hash_equals($adminPassword, $password)) {
        session_regenerate_id(true);

        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_user'] = $adminUser;
        $_SESSION['last_activity'] = time();

        header('Location: index.php');
        exit;
    }

    $error = 'Usuario o contraseña incorrectos.';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login admin | Nexo Motors Import</title>
  <link rel="stylesheet" href="/styles.css">
</head>

<body>
<main class="admin-login">
  <section class="admin-login__card">
    <p class="eyebrow">Acceso privado</p>
    <h1 class="admin-login__title">Panel admin</h1>

    <?php if ($error): ?>
      <p class="admin-login__error">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
      </p>
    <?php endif; ?>

    <form class="admin-form" method="post">
      <label>
        <span>Usuario</span>
        <input type="text" name="usuario" required autocomplete="username">
      </label>

      <label>
        <span>Contraseña</span>
        <input type="password" name="password" required autocomplete="current-password">
      </label>

      <button class="button button--primary" type="submit">
        Entrar
      </button>
    </form>
  </section>
</main>
</body>
</html>
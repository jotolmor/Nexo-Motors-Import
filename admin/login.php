<?php
session_start();

$error = '';

$adminUser = 'admin';
$adminPassword = 'admin123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($user === $adminUser && $password === $adminPassword) {
        $_SESSION['admin_logged'] = true;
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
  <title>Login</title>
  <link rel="stylesheet" href="/styles.css">
</head>
<body>

<h1>Login admin</h1>

<?php if ($error): ?>
<p><?= $error ?></p>
<?php endif; ?>

<form method="post">
  <input type="text" name="usuario" placeholder="Usuario">
  <input type="password" name="password" placeholder="Contraseña">
  <button>Entrar</button>
</form>

</body>
</html>
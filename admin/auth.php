<?php

session_start();

$sessionLifetime = 1800; // 30 minutos

if (empty($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

if (
    isset($_SESSION['last_activity']) &&
    time() - $_SESSION['last_activity'] > $sessionLifetime
) {
    $_SESSION = [];
    session_destroy();

    header('Location: login.php?expired=1');
    exit;
}

$_SESSION['last_activity'] = time();
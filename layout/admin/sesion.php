<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si no hay sesión activa, redirige al login
if (empty($_SESSION['sesion_email'])) {
    header('Location: /admin/login.php');
    exit;
}

<?php
// Iniciar sesión si no está iniciada (por seguridad)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Biblioteca - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/adminlte/dist/css/adminlte.min.css">
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/css/style.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar -->
    <?php include __DIR__ . '/../principal/partials/header.php'; ?>

    <!-- Main Sidebar Container -->
    <?php include __DIR__ . '/../principal/partials/sidebar.php'; ?>

    <!-- Content Wrapper. Contenedor principal -->
    <div class="content-wrapper">

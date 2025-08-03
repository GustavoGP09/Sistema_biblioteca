<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Sistema Biblioteca - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="/sis_biblioteca/admin/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/sis_biblioteca/admin/assets/adminlte/dist/css/adminlte.min.css">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="/sis_biblioteca/admin/assets/css/style.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Header -->
    <?php include __DIR__ . '/partials/header.php'; ?>

    <!-- Sidebar con roles -->
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Contenedor principal del contenido -->
    <div class="content-wrapper">
        <?php
        if (isset($contenido) && file_exists($contenido)) {
            include $contenido;
        } else {
            echo "<section class='content'><div class='container-fluid'><h3>Contenido no encontrado</h3></div></section>";
        }
        ?>
    </div>

    <!-- Footer -->
    <?php include __DIR__ . '/partials/footer.php'; ?>

</div>

<!-- Scripts de AdminLTE -->
<script src="/sis_biblioteca/admin/assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="/sis_biblioteca/admin/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/sis_biblioteca/admin/assets/adminlte/dist/js/adminlte.min.js"></script>

</body>
</html>

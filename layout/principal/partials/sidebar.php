<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nombre = $_SESSION['sesion_nombre'] ?? '';
$cargo = $_SESSION['sesion_cargo'] ?? '';

// Página actual, solo nombre archivo
$pagina_actual = basename($_SERVER['PHP_SELF']);

function activo(array $paginas) {
    global $pagina_actual;
    return in_array($pagina_actual, $paginas) ? 'active' : '';
}

function menu_abierto(array $paginas) {
    global $pagina_actual;
    return in_array($pagina_actual, $paginas) ? 'menu-open' : '';
}
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Logo -->
    <a href="/admin/index.php" class="brand-link">
        <img src="https://tu-sitio.com/ruta/logo.png" alt="Biblioteca Logo"
             class="brand-image elevation-3"
             style="width: 150px; height: auto; opacity: .8;">
        <span class="brand-text font-weight-light"></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Panel de Usuario -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="Usuario"
                     class="elevation-2"
                     style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; opacity: .8;">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?= htmlspecialchars($nombre) ?></a>
            </div>
        </div>

        <!-- Menú lateral -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <!-- Menú de Libros -->
                <li class="nav-item has-treeview <?= menu_abierto(['index.php', 'digital.php', 'fisico.php', 'subir_libro.php']) ?>">
                    <a href="#" class="nav-link menu-toggle <?= activo(['index.php', 'digital.php', 'fisico.php', 'subir_libro.php']) ?>">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Libros<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview pl-3">
                        <?php if (strtolower($cargo) === 'administrador'): ?>
                            <li class="nav-item">
                                <a href="/sis_biblioteca/admin/prestamos/index.php" class="nav-link <?= activo(['index.php']) ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Gestión de préstamos</p>
                                </a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a href="/sis_biblioteca/admin/libros/digital.php" class="nav-link <?= activo(['digital.php']) ?>">
                                <i class="far fa-circle nav-icon text-primary"></i>
                                <p>Libros Digitales</p>
                            </a>
                        </li>

                        <?php if (strtolower($cargo) === 'administrador'): ?>
                            <li class="nav-item">
                                <a href="/sis_biblioteca/admin/libros/subir_libro.php" class="nav-link <?= activo(['subir_libro.php']) ?>">
                                    <i class="far fa-circle nav-icon text-success"></i>
                                    <p>Subir Libro Digital</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/sis_biblioteca/admin/libros/fisico.php" class="nav-link <?= activo(['fisico.php']) ?>">
                                    <i class="far fa-circle nav-icon text-info"></i>
                                    <p>Listado Libros Físicos</p>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- Menú de Usuarios (solo para Administrador) -->
                <?php if (strtolower($cargo) === 'administrador'): ?>
                    <li class="nav-item has-treeview <?= menu_abierto(['index.php', 'create.php', 'edit.php', 'delete.php']) ?>">
                        <a href="#" class="nav-link menu-toggle <?= activo(['index.php', 'create.php', 'edit.php', 'delete.php']) ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Usuarios<i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview pl-3">
                            <li class="nav-item">
                                <a href="/sis_biblioteca/admin/usuarios/index.php" class="nav-link <?= activo(['index.php']) ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Lista de Usuarios</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/sis_biblioteca/admin/usuarios/create.php" class="nav-link <?= activo(['create.php']) ?>">
                                    <i class="far fa-circle nav-icon text-success"></i>
                                    <p>Crear Usuario</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/sis_biblioteca/admin/usuarios/edit.php" class="nav-link <?= activo(['edit.php']) ?>">
                                    <i class="far fa-circle nav-icon text-warning"></i>
                                    <p>Editar Usuario</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/sis_biblioteca/admin/usuarios/delete.php" class="nav-link <?= activo(['delete.php']) ?>">
                                    <i class="far fa-circle nav-icon text-danger"></i>
                                    <p>Eliminar Usuario</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

            </ul>
        </nav>
    </div>
</aside>

<!-- Script para menú desplegable -->
<script>
document.querySelectorAll('.menu-toggle').forEach(el => {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        const parent = this.closest('li.has-treeview');
        parent.classList.toggle('menu-open');
    });
});
</script>

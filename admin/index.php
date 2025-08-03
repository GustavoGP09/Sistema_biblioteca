<?php
session_start();

// Incluir configuraciones y conexión
include __DIR__ . '/../app/config/config.php';
include __DIR__ . '/../app/config/conexion.php';

// Aquí debería ir la carga de la sesión y datos de usuario si los necesitas
// Ejemplo (ajusta según tu sistema):
// include __DIR__ . '/../layout/admin/sesion.php';
// include __DIR__ . '/../layout/admin/datos_sesion_user.php';

// Definir la vista que se va a cargar (por defecto, panel de bienvenida)
$modulo = $_GET['mod'] ?? 'panel_bienvenida.php';

// Construir ruta segura al contenido
$modulo = basename($modulo);
$contenido = __DIR__ . "/$modulo";

// Si el archivo no existe, cargar panel de bienvenida por defecto
if (!file_exists($contenido)) {
    $contenido = __DIR__ . '/panel_bienvenida.php';
}

// Incluir layout base, pasando el contenido a mostrar
include __DIR__ . '/../layout/principal/layout.php';

<?php
// Iniciar sesión por si no está activa
session_start();

// Eliminar todas las variables de sesión
$_SESSION = array();

// Destruir la sesión completamente
session_destroy();

// Redirigir al login
header("Location: login.php");
exit;

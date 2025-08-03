<?php
/**
 * Configuración general del sistema
 * Modificado para definir ROOT_PATH y tus constantes de BD
 */

// Define la raíz absoluta del proyecto (carpeta sis_biblioteca)
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(__DIR__ . '/../../'));
}

// Constantes para conexión a la base de datos (local)
define('BD_SERVIDOR', 'localhost');
define('BD_USUARIO', 'root');
define('BD_PASSWORD', '');
define('BD_SISTEMA', 'sis_biblioteca');

// URL base
define('BASE_URL', '/sis_biblioteca');

// Zona horaria
date_default_timezone_set("America/Mexico_City");

// Variables globales que puedes usar
$fechaHora = date('Y-m-d H:i:s');
$estado_del_registro = "1";

// URL base completa (para uso en vistas o scripts JS)
$URL = "http://localhost/sis_biblioteca";

// Si tienes un entorno de servidor, descomenta y ajusta:
/*
define('BD_SERVIDOR', 'localhost');
define('BD_USUARIO', 'root');
define('BD_PASSWORD', '');
define('BD_SISTEMA', 'sis_biblioteca');
// $URL = "http://www.sis_biblioteca.com";
*/

// Nota: No hacer includes en este archivo para evitar problemas de dependencias.

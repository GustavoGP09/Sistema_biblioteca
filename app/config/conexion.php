<?php
// Conexión PDO usando las constantes definidas en config.php

try {
    $pdo = new PDO(
        "mysql:host=" . BD_SERVIDOR . ";dbname=" . BD_SISTEMA . ";charset=utf8",
        BD_USUARIO,
        BD_PASSWORD
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error en la conexión a la base de datos: " . $e->getMessage());
}

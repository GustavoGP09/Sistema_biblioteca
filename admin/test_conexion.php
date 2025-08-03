<?php
// Carga tu configuración
include(__DIR__ . '/../app/config/config.php');
include(__DIR__ . '/../app/config/conexion.php');

try {
    // Intentamos hacer una consulta simple
    $stmt = $pdo->query("SELECT NOW() as ahora");
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Conexión exitosa a la base de datos. Hora del servidor: " . $resultado['ahora'];
} catch (PDOException $e) {
    die("Error en la consulta: " . $e->getMessage());
}

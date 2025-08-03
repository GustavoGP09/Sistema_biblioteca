<?php
session_start();

require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/conexion.php';

header('Content-Type: application/json');

$query = $_GET['query'] ?? '';
$query = trim($query);

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id_libro, codigo, titulo, autor FROM tb_libros WHERE estado = '1' AND (codigo LIKE :q OR titulo LIKE :q OR autor LIKE :q) LIMIT 10");
    $stmt->execute([':q' => "%$query%"]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($resultados);

} catch (Exception $e) {
    echo json_encode([]);
}

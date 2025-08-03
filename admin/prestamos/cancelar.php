<?php
session_start();

require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/conexion.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['msj_error'] = "ID de préstamo inválido.";
    header('Location: index.php');
    exit;
}

$id_prestamo = (int) $_GET['id'];

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare("SELECT id_libro, estado FROM tb_prestamos WHERE id_prestamo = :id");
    $stmt->execute([':id' => $id_prestamo]);
    $prestamo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$prestamo) {
        throw new Exception("Préstamo no encontrado.");
    }

    $estado = strtolower($prestamo['estado']);
    if ($estado === 'cancelado') {
        throw new Exception("El préstamo ya fue cancelado.");
    }
    if ($estado === 'devuelto') {
        throw new Exception("El préstamo ya fue devuelto y no puede ser cancelado.");
    }

    $id_libro = $prestamo['id_libro'];

    $stmt = $pdo->prepare("UPDATE tb_prestamos SET estado = 'cancelado', fecha_devolucion_real = NULL WHERE id_prestamo = :id");
    $stmt->execute([':id' => $id_prestamo]);

    $stmt = $pdo->prepare("UPDATE tb_libros SET estado = 1 WHERE id_libro = :id_libro");
    $stmt->execute([':id_libro' => $id_libro]);

    $pdo->commit();

    $_SESSION['msj'] = "Préstamo cancelado correctamente.";
    header('Location: index.php');
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['msj_error'] = "Error al cancelar el préstamo: " . $e->getMessage();
    header('Location: index.php');
    exit;
}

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

    if (strtolower($prestamo['estado']) === 'devuelto') {
        throw new Exception("El préstamo ya fue devuelto.");
    }

    $id_libro = $prestamo['id_libro'];

    $fechaActual = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("UPDATE tb_prestamos SET fecha_devolucion_real = :fecha, estado = 'devuelto' WHERE id_prestamo = :id");
    $stmt->execute([
        ':fecha' => $fechaActual,
        ':id' => $id_prestamo,
    ]);

    $stmt = $pdo->prepare("UPDATE tb_libros SET estado = '1' WHERE id_libro = :id_libro");
    $stmt->execute([':id_libro' => $id_libro]);

    $pdo->commit();

    $_SESSION['msj'] = "Préstamo devuelto exitosamente.";
    header('Location: index.php');
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['msj_error'] = "Error al devolver el préstamo: " . $e->getMessage();
    header('Location: index.php');
    exit;
}

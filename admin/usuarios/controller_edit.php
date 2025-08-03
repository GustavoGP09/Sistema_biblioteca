<?php
session_start();
include('../../app/config/config.php');
include('../../app/config/conexion.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibir y sanitizar datos
    $id_libro = $_POST['id_libro'] ?? null;
    $codigo = $_POST['codigo'] ?? '';
    $area = $_POST['area'] ?? '';
    $titulo = $_POST['titulo'] ?? '';
    $autor = $_POST['autor'] ?? '';
    $ficha = $_POST['ficha'] ?? null;
    $editorial = $_POST['editorial'] ?? '';
    $formato = $_POST['formato'] ?? '';
    $ejemplares = $_POST['ejemplares'] ?? null;
    $ubicacion = $_POST['ubicacion'] ?? '';
    $observaciones = $_POST['observaciones'] ?? '';

    // Validación básica (puedes ampliar)
    if (empty($id_libro) || empty($area) || empty($titulo) || empty($autor) || empty($editorial)) {
        $_SESSION['msj'] = "Campos obligatorios incompletos.";
        header("Location: edit.php?id=" . urlencode($id_libro));
        exit;
    }

    try {
        // Preparar la sentencia para actualizar
        $stmt = $pdo->prepare('UPDATE tb_libros SET
            area = :area,
            titulo = :titulo,
            autor = :autor,
            ficha = :ficha,
            editorial = :editorial,
            formato = :formato,
            ejemplares = :ejemplares,
            ubicacion = :ubicacion,
            observaciones = :observaciones,
            fyh_actualizacion = NOW()
            WHERE id_libro = :id_libro
        ');

        $stmt->bindParam(':area', $area);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':autor', $autor);
        $stmt->bindParam(':ficha', $ficha, PDO::PARAM_INT);
        $stmt->bindParam(':editorial', $editorial);
        $stmt->bindParam(':formato', $formato);
        $stmt->bindParam(':ejemplares', $ejemplares, PDO::PARAM_INT);
        $stmt->bindParam(':ubicacion', $ubicacion);
        $stmt->bindParam(':observaciones', $observaciones);
        $stmt->bindParam(':id_libro', $id_libro, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['msj'] = "Libro actualizado correctamente.";
            header("Location: fisico.php");
            exit;
        } else {
            $_SESSION['msj'] = "Error al actualizar el libro.";
            header("Location: edit.php?id=" . urlencode($id_libro));
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['msj'] = "Error en la base de datos: " . $e->getMessage();
        header("Location: edit.php?id=" . urlencode($id_libro));
        exit;
    }
} else {
    header("Location: fisico.php");
    exit;
}

<?php
include ('../../app/config/config.php');
include ('../../app/config/conexion.php');

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_libro = $_POST['id_libro'];
    $codigo = $_POST['codigo'];
    $area = $_POST['area'];
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $numero = $_POST['numero'] ?? null;
    $ficha = $_POST['ficha'];
    $editorial = $_POST['editorial'];
    $formato = $_POST['formato'];
    $ejemplares = $_POST['ejemplares'];
    $ubicacion = $_POST['ubicacion'] ?? '';
    $observaciones = $_POST['observaciones'];

    // Puedes volver a generar el código si quieres o dejar el mismo
    // Aquí voy a mantener el mismo código, pero podrías replicar la lógica si lo prefieres.

    $sentencia = $pdo->prepare('UPDATE tb_libros SET
        area = :area,
        titulo = :titulo,
        autor = :autor,
        numero = :numero,
        ficha = :ficha,
        editorial = :editorial,
        formato = :formato,
        ejemplares = :ejemplares,
        ubicacion = :ubicacion,
        observaciones = :observaciones
        WHERE id_libro = :id_libro');

    $sentencia->bindParam(':area', $area);
    $sentencia->bindParam(':titulo', $titulo);
    $sentencia->bindParam(':autor', $autor);
    $sentencia->bindParam(':numero', $numero);
    $sentencia->bindParam(':ficha', $ficha);
    $sentencia->bindParam(':editorial', $editorial);
    $sentencia->bindParam(':formato', $formato);
    $sentencia->bindParam(':ejemplares', $ejemplares);
    $sentencia->bindParam(':ubicacion', $ubicacion);
    $sentencia->bindParam(':observaciones', $observaciones);
    $sentencia->bindParam(':id_libro', $id_libro, PDO::PARAM_INT);

    if ($sentencia->execute()) {
        $_SESSION['msj'] = "Libro actualizado correctamente.";
        header('Location: ' . $URL . '/admin/libros/fisico.php');
        exit;
    } else {
        $_SESSION['msj'] = "Error al actualizar el libro.";
        header('Location: ' . $URL . '/admin/libros/edit.php?id=' . $id_libro);
        exit;
    }
} else {
    header('Location: ' . $URL . '/admin/libros/fisico.php');
    exit;
}

<?php
include ('../../app/config/config.php');
include ('../../app/config/conexion.php');

session_start();

// Capturar variables POST
$codigo = $_POST['codigo'];
$area = $_POST['area'];
$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$numero = $_POST['numero'] ?? null; // si lo usas
$ficha = $_POST['ficha'];
$editorial = $_POST['editorial'];
$formato = $_POST['formato'];
$ejemplares = $_POST['ejemplares'];
$ubicacion = $_POST['ubicacion'] ?? '';  // Campo nuevo
$observaciones = $_POST['observaciones'];

// Generar fecha y estado
$fechaHora = date('Y-m-d H:i:s');
$estado_del_registro = 1;

// Extraer iniciales para generar código
function extraerIniciales($texto, $num_chars = 1) {
    $palabras = explode(" ", $texto);
    $iniciales = "";
    foreach ($palabras as $palabra) {
        $iniciales .= substr($palabra, 0, $num_chars);
    }
    return strtoupper($iniciales);
}

$letras_extraidas_del_area = extraerIniciales($area, 3);
$letras_extraidas_del_autor = extraerIniciales($autor, 1);
$letras_extraidas_de_la_editorial = extraerIniciales($editorial, 1);
$letras_extraidas_del_formato = extraerIniciales($formato, 1);

$codigo_generado = $letras_extraidas_del_formato . $codigo .  "-" .  $letras_extraidas_del_area . $letras_extraidas_del_autor . "-"  . $letras_extraidas_de_la_editorial . $ficha;

// Preparar consulta
$sentencia = $pdo->prepare('INSERT INTO tb_libros
    (codigo, area, titulo, autor, numero, ficha, editorial, formato, ejemplares, ubicacion, observaciones, fyh_creacion, estado)
    VALUES
    (:codigo, :area, :titulo, :autor, :numero, :ficha, :editorial, :formato, :ejemplares, :ubicacion, :observaciones, :fyh_creacion, :estado)');

$sentencia->bindParam(':codigo', $codigo_generado);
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
$sentencia->bindParam(':fyh_creacion', $fechaHora);
$sentencia->bindParam(':estado', $estado_del_registro);

if($sentencia->execute()){
    $_SESSION['msj'] = "Se registró el libro de manera correcta";
    header('Location:' .$URL.'/admin/libros/fisico.php'); // Ajusta a la ruta real que uses para listado
    exit;
}else{
    $_SESSION['msj'] = "Error al introducir la información a la base de datos.";
    header('Location:' .$URL.'/admin/libros/create.php');
    exit;
}

<?php
if (isset($_FILES['archivo_csv'])) {
    $archivo = $_FILES['archivo_csv']['tmp_name'];

    $conexion = new mysqli("localhost", "root", "", "sis_biblioteca");
    if ($conexion->connect_error) {
        die("Conexión fallida: " . $conexion->connect_error);
    }

    // Leer archivo completo para detectar separador
    $contenido = file_get_contents($archivo);
    
    // Detectar separador: primero intenta coma, luego punto y coma, luego tab
    if (strpos($contenido, ",") !== false) {
        $separador = ",";
    } elseif (strpos($contenido, ";") !== false) {
        $separador = ";";
    } elseif (strpos($contenido, "\t") !== false) {
        $separador = "\t";
    } else {
        die("No se detectó separador válido en el archivo.");
    }

    $handle = fopen($archivo, "r");

    while (($datos = fgetcsv($handle, 1000, $separador)) !== FALSE) {
        // Validar que haya al menos 8 columnas para evitar errores
        if(count($datos) < 8) {
            continue; // salto filas mal formateadas
        }

        // Sanitizar datos y manejar posibles NULLs
        $codigo = $conexion->real_escape_string($datos[0]);
        $area = $conexion->real_escape_string($datos[1]);
        $autor = $conexion->real_escape_string($datos[2]);
        $editorial = $conexion->real_escape_string($datos[3]);
        $titulo = !empty($datos[4]) ? $conexion->real_escape_string($datos[4]) : NULL;
        $ficha = !empty($datos[5]) ? $conexion->real_escape_string($datos[5]) : NULL;
        $formato = $conexion->real_escape_string($datos[6]);
        $ejemplares = $conexion->real_escape_string($datos[7]);
        $observaciones = !empty($datos[8]) ? $conexion->real_escape_string($datos[8]) : NULL;

        $fecha_actual = date('Y-m-d H:i:s');
        $estado = '1';

        $sql = "INSERT INTO tb_libros (codigo, area, autor, editorial, titulo, ficha, formato, ejemplares, observaciones, fyh_creacion, fyh_actualizacion, fyh_eliminacion, estado)
                VALUES (
                    '$codigo', 
                    '$area', 
                    '$autor', 
                    '$editorial', 
                    " . ($titulo !== NULL ? "'$titulo'" : "NULL") . ",
                    " . ($ficha !== NULL ? "'$ficha'" : "NULL") . ",
                    '$formato', 
                    '$ejemplares', 
                    " . ($observaciones !== NULL ? "'$observaciones'" : "NULL") . ",
                    '$fecha_actual', 
                    NULL, 
                    NULL, 
                    '$estado'
                )";

        $conexion->query($sql);
    }

    fclose($handle);
    echo "✅ Importación completa con separador detectado: '$separador'.";
} else {
    echo "❌ No se recibió ningún archivo CSV.";
}
?>

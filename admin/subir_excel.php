<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir CSV</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 10px; width: 400px; margin: auto; }
        input[type="file"] { margin-bottom: 15px; }
        input[type="submit"] {
            background: green; color: white; border: none;
            padding: 10px 20px; cursor: pointer; border-radius: 5px;
        }
    </style>
</head>
<body>
    <h2>Subir Archivo CSV</h2>
    <form action="procesar_csv.php" method="POST" enctype="multipart/form-data">
        <label>Selecciona archivo CSV:</label><br>
        <input type="file" name="archivo_csv" accept=".csv" required><br>
        <input type="submit" value="Importar Datos">
    </form>
</body>
</html>

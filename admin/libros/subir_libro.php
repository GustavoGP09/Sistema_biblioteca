<?php
include ('../../app/config/config.php');
include ('../../app/config/conexion.php');
include ('../../layout/admin/sesion.php');
include ('../../layout/admin/datos_sesion_user.php');

// Solo permitir acceso a administradores
if (strtolower($_SESSION['sesion_cargo']) !== 'administrador') {
    header('Location: digital.php');
    exit;
}

// Ruta absoluta a carpeta PDFs
$pdfFolder = __DIR__ . '/digitales/';

// Proceso para eliminar archivo PDF, antes de enviar contenido
if (isset($_GET['eliminar'])) {
    $archivoEliminar = basename($_GET['eliminar']); // protección básica contra path traversal
    $rutaEliminar = $pdfFolder . $archivoEliminar;

    if (file_exists($rutaEliminar)) {
        unlink($rutaEliminar);
        header('Location: subir_libro.php?msg=eliminado');
        exit;
    } else {
        header('Location: subir_libro.php?msg=error_eliminar');
        exit;
    }
}

// Aquí ya incluimos la parte visual y resto del código
include ('../../layout/admin/parte1.php');

// Temas disponibles
$temas = [
    'Programación',
    'Algoritmos y Estructuras de Datos',
    'Bases de Datos y SQL',
    'Redes de Computadoras',
    'Seguridad Informática y Ciberseguridad',
    'Sistemas Operativos',
    'Desarrollo Web',
    'Inteligencia Artificial y Machine Learning',
    'Computación en la Nube',
    'Arquitectura de Computadoras',
    'Internet de las Cosas',
    'Lenguajes de Programación',
    'Desarrollo de Aplicaciones Móviles',
    'Ingeniería de Software',
    'Administración de Servidores y Servicios',
    'Virtualización y Contenedores',
    'Ética y Legislación Informática',
    'Big Data y Análisis de Datos',
    'Automatización y Robótica',
    'Fundamentos de Administración',
    'Contabilidad Básica y Avanzada',
    'Finanzas y Gestión Financiera',
    'Marketing y Ventas',
    'Recursos Humanos y Gestión del Talento',
    'Planificación Estratégica',
    'Emprendimiento y Plan de Negocios',
    'Economía Empresarial',
    'Logística y Cadena de Suministro',
    'Legislación Laboral y Empresarial',
    'Gestión de Proyectos',
    'Sistemas de Información Empresarial',
    'Ética Empresarial y Responsabilidad Social',
    'Comercio Electrónico',
    'Negociación y Comunicación Empresarial',
    'Contabilidad General',
    'Normas Internacionales de Información Financiera',
    'Auditoría y Control Interno',
    'Impuestos y Legislación Fiscal',
    'Análisis Financiero',
    'Costos y Presupuestos',
    'Contabilidad de Gestión',
    'Sistemas Contables y ERP',
    'Finanzas Corporativas',
    'Tesorería y Gestión de Caja',
    'Contabilidad Electrónica',
    'Declaraciones Fiscales',
    'Ética Profesional en Contabilidad',
    'Matemáticas Aplicadas',
    'Comunicación Oral y Escrita',
    'Habilidades Blandas',
    'Inglés Técnico para Negocios y Tecnología',
    'Desarrollo Sustentable y Medio Ambiente',
    'Innovación y Tecnología',
];

// Obtener archivos PDF actuales para mostrar en tabla de eliminar
$pdfFiles = array_filter(scandir($pdfFolder), function($file) use ($pdfFolder) {
    return is_file($pdfFolder . $file) && strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'pdf';
});
?>

<div class="container mt-4">
    <h2 class="text-success mb-4 text-center">Subir Libro Digital</h2>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'ok'): ?>
            <div class="alert alert-success">📘 ¡Libro subido exitosamente!</div>
        <?php elseif ($_GET['msg'] === 'error'): ?>
            <div class="alert alert-danger">❌ Ocurrió un error al subir el archivo. Asegúrate de que sea un PDF.</div>
        <?php elseif ($_GET['msg'] === 'eliminado'): ?>
            <div class="alert alert-warning">📕 Libro eliminado correctamente.</div>
        <?php elseif ($_GET['msg'] === 'error_eliminar'): ?>
            <div class="alert alert-danger">❌ Error al eliminar el libro. El archivo no existe.</div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Formulario de subida -->
    <form action="subir_libro.php" method="POST" enctype="multipart/form-data" class="border p-4 rounded shadow-sm bg-light mb-5">
        <div class="mb-3">
            <label for="tema" class="form-label">Tema del Libro</label>
            <select name="tema" id="tema" class="form-select" required>
                <option value="">-- Selecciona un tema --</option>
                <?php foreach ($temas as $tema): ?>
                    <option value="<?= htmlspecialchars($tema) ?>"><?= htmlspecialchars($tema) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="pdf" class="form-label">Archivo PDF</label>
            <input type="file" name="pdf" id="pdf" accept=".pdf" class="form-control" required>
        </div>

        <button type="submit" name="subir" class="btn btn-success">Subir Libro</button>
        <a href="digital.php" class="btn btn-danger">Cancelar</a>
    </form>

    <!-- Tabla para eliminar libros -->
     <h3 class="text-danger mb-3">   <center>Eliminar Libro Digital</center></h3>
    <?php if (empty($pdfFiles)): ?>
        <p class="fst-italic">No hay libros digitales para eliminar.</p>
    <?php else: ?>
        <table class="table table-bordered table-striped shadow-sm">
            <thead class="table-danger">
                <tr>
                    <th>Nombre del Libro</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pdfFiles as $file): ?>
                    <tr>
                        <td><?= htmlspecialchars($file) ?></td>
                        <td>
                            <a href="?eliminar=<?= rawurlencode($file) ?>"
                               onclick="return confirm('¿Seguro que deseas eliminar <?= htmlspecialchars(addslashes($file)) ?>? Esta acción no se puede deshacer.')"
                               class="btn btn-sm btn-danger">
                               Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
include ('../../layout/admin/parte2.php');

// Procesamiento al subir el archivo PDF
if (isset($_POST['subir'])) {
    $tema = $_POST['tema'] ?? '';
    $archivo = $_FILES['pdf'];

    if ($archivo['error'] === UPLOAD_ERR_OK && strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION)) === 'pdf') {
        // Para evitar conflictos, mejor limpiar nombre archivo y concatenar tema
        $nombreArchivo = $tema . ' - ' . basename($archivo['name']);
        $destino = $pdfFolder . $nombreArchivo;

        if (move_uploaded_file($archivo['tmp_name'], $destino)) {
            header('Location: subir_libro.php?msg=ok');
            exit;
        }
    }

    header('Location: subir_libro.php?msg=error');
    exit;
}
?>

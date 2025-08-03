<?php
include ('../../app/config/config.php');
include ('../../app/config/conexion.php');
include('../../layout/admin/sesion.php');
include('../../layout/admin/datos_sesion_user.php');
include ('../../layout/admin/parte1.php');

// Ruta absoluta a carpeta PDFs
$pdfFolder = __DIR__ . '/digitales/';

// Función para eliminar archivo PDF (solo admin)
if (isset($_GET['eliminar']) && isset($_SESSION['cargo']) && $_SESSION['cargo'] === 'admin') {
    $archivoEliminar = basename($_GET['eliminar']); // seguridad básica
    $rutaEliminar = $pdfFolder . $archivoEliminar;

    if (file_exists($rutaEliminar)) {
        unlink($rutaEliminar);
        header('Location: digital.php?msg=eliminado');
        exit;
    } else {
        header('Location: digital.php?msg=error_eliminar');
        exit;
    }
}

// Obtener PDFs
$pdfFiles = array_filter(scandir($pdfFolder), function($file) use ($pdfFolder) {
    return is_file($pdfFolder . $file) && strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'pdf';
});

// Temas
$temas = [
    'Todos',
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

// Función para asignar tema según nombre archivo (simplificada)
function obtenerTemaArchivo($filename, $temas) {
    $filename_lower = strtolower($filename);
    foreach ($temas as $tema) {
        if ($tema === 'Todos') continue;
        if (stripos($filename_lower, strtolower($tema)) !== false) {
            return $tema;
        }
    }
    return 'Otros';
}

$archivosConTema = [];
foreach ($pdfFiles as $file) {
    $archivosConTema[$file] = obtenerTemaArchivo($file, $temas);
}
?>

<div class="container py-4">

    <h1 class="text-center mb-4 text-success">Libros Digitales Disponibles</h1>

    <?php if(isset($_SESSION['cargo']) && $_SESSION['cargo'] === 'admin'): ?>
        <div class="text-end mb-3">
            <a href="subir_libro.php" class="btn btn-success">Subir nuevo libro</a>
        </div>
    <?php endif; ?>

    <!-- Filtros -->
    <input type="text" id="busqueda" class="form-control mb-3" placeholder="Buscar libro por nombre..." style="max-width: 400px; margin:auto;">
    <select id="filtroTema" class="form-select mb-4" style="max-width:400px; margin:auto;">
        <?php foreach($temas as $tema): ?>
            <option value="<?= htmlspecialchars($tema) ?>"><?= htmlspecialchars($tema) ?></option>
        <?php endforeach; ?>
    </select>

    <!-- Mensajes de estado -->
    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'eliminado'): ?>
            <div class="alert alert-success text-center">📁 Libro digital eliminado exitosamente.</div>
        <?php elseif ($_GET['msg'] === 'error_eliminar'): ?>
            <div class="alert alert-danger text-center">❌ Error: No se encontró el archivo para eliminar.</div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if(empty($pdfFiles)): ?>
        <p class="text-center fst-italic">No hay libros digitales disponibles.</p>
    <?php else: ?>
        <!-- Tabla para ver y descargar -->
        <table class="table table-striped shadow-sm" id="tablaLibros">
            <thead class="table-success">
                <tr>
                    <th>Nombre del Libro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($archivosConTema as $file => $tema): ?>
                    <tr data-tema="<?= htmlspecialchars($tema) ?>">
                        <td><?= htmlspecialchars($file) ?></td>
                        <td>
                            <a href="digitales/<?= rawurlencode($file) ?>" target="_blank" class="btn btn-primary btn-sm">Ver PDF</a>
                            <a href="digitales/<?= rawurlencode($file) ?>" download class="btn btn-success btn-sm">Descargar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Tabla para eliminar libros (solo admin) -->
        <?php if(isset($_SESSION['cargo']) && $_SESSION['cargo'] === 'admin'): ?>
            <div class="mt-5">
                <h2 class="text-danger mb-4 text-center"># Eliminar Libro Digital</h2>
                <table class="table table-bordered table-striped shadow-sm" id="tablaEliminarLibros">
                    <thead class="bg-danger text-white">
                        <tr>
                            <th>Nombre del Libro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pdfFiles as $file): ?>
                        <tr>
                            <td><?= htmlspecialchars($file) ?></td>
                            <td>
                                <a href="digital.php?eliminar=<?= rawurlencode($file) ?>"
                                   onclick="return confirm('¿Seguro que quieres eliminar <?= addslashes($file) ?>? Esta acción no se puede deshacer.')"
                                   class="btn btn-danger btn-sm">
                                   Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script>
const inputBusqueda = document.getElementById('busqueda');
const filtroTema = document.getElementById('filtroTema');
const tabla = document.getElementById('tablaLibros');
const filas = tabla ? tabla.tBodies[0].rows : [];

function filtrarLibros() {
    const filtroTexto = inputBusqueda.value.toLowerCase();
    const filtroSeleccionado = filtroTema.value;

    for (let fila of filas) {
        const nombreLibro = fila.cells[0].textContent.toLowerCase();
        const temaLibro = fila.getAttribute('data-tema');

        const cumpleFiltroTexto = nombreLibro.includes(filtroTexto);
        const cumpleFiltroTema = filtroSeleccionado === 'Todos' || temaLibro === filtroSeleccionado;

        fila.style.display = (cumpleFiltroTexto && cumpleFiltroTema) ? '' : 'none';
    }
}

inputBusqueda.addEventListener('input', filtrarLibros);
filtroTema.addEventListener('change', filtrarLibros);
</script>

<?php
include ('../../layout/admin/parte2.php');
?>

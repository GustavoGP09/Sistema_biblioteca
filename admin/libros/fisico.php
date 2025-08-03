<?php
// ---------- CONFIGURACIÓN Y SESIÓN ----------
define('ROOT_PATH', dirname(__DIR__, 2));

include ROOT_PATH . '/app/config/config.php';
include ROOT_PATH . '/app/config/conexion.php';
include ROOT_PATH . '/layout/admin/sesion.php';
include ROOT_PATH . '/layout/admin/datos_sesion_user.php';

// ---------- PARÁMETROS DE LISTADO / BÚSQUEDA ----------
$limiteOpciones = [10, 25, 50];
$limite  = (isset($_GET['limite'])  && in_array((int)$_GET['limite'],  $limiteOpciones)) ? (int)$_GET['limite']  : 10;
$pagina  = (isset($_GET['pagina'])  && (int)$_GET['pagina'] > 0)        ? (int)$_GET['pagina'] : 1;
$busqueda= isset($_GET['busqueda']) ? trim($_GET['busqueda'])           : '';
$ajax    = (isset($_GET['ajax'])    && $_GET['ajax'] === '1');

$offset  = ($pagina - 1) * $limite;

// ---------- CONSTRUCCIÓN DE CONSULTA ----------
$sqlWhere = "WHERE estado = '1'";
$params   = [];

if ($busqueda !== '') {
    $sqlWhere .= " AND (
        codigo        LIKE :busqueda OR
        area          LIKE :busqueda OR
        autor         LIKE :busqueda OR
        editorial     LIKE :busqueda OR
        titulo        LIKE :busqueda OR
        ubicacion     LIKE :busqueda OR
        observaciones LIKE :busqueda
    )";
    $params[':busqueda'] = "%{$busqueda}%";
}

// total de registros filtrados
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM tb_libros {$sqlWhere}");
$stmtCount->execute($params);
$totalRegistros = $stmtCount->fetchColumn();

// consulta paginada
$sql = "SELECT * FROM tb_libros {$sqlWhere} ORDER BY id_libro DESC LIMIT :offset, :limite";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v, PDO::PARAM_STR);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limite',  $limite,  PDO::PARAM_INT);
$stmt->execute();
$libros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ---------- RESPUESTA AJAX (solo <tbody>) ----------
if ($ajax) {
    if (!$libros) {
        echo '<tr><td colspan="12" class="text-center text-warning font-weight-bold">
                <i class="fas fa-exclamation-triangle"></i> Lo sentimos, no tenemos registros con la información que buscó.
              </td></tr>';
        exit;
    }
    $n = $offset + 1;
    foreach ($libros as $l) {
        echo '<tr>';
        echo '<td>' . $n++ . '</td>';
        echo '<td>' . htmlspecialchars($l['codigo'])       . '</td>';
        echo '<td>' . htmlspecialchars($l['area'])         . '</td>';
        echo '<td>' . htmlspecialchars($l['autor'])        . '</td>';
        echo '<td>' . htmlspecialchars($l['editorial'])    . '</td>';
        echo '<td>' . htmlspecialchars($l['titulo'])       . '</td>';
        echo '<td>' . htmlspecialchars($l['ficha'])        . '</td>';
        echo '<td>' . htmlspecialchars($l['formato'])      . '</td>';
        echo '<td>' . htmlspecialchars($l['ejemplares'])   . '</td>';
        echo '<td>' . htmlspecialchars($l['ubicacion'])    . '</td>';
        echo '<td>' . htmlspecialchars($l['observaciones']). '</td>';
        echo '<td><center>
                <a href="edit.php?id=' . urlencode($l['id_libro']) . '" class="btn btn-success btn-sm">Editar <i class="fas fa-pen"></i></a>
                <a href="delete.php?id=' . urlencode($l['id_libro']) . '" class="btn btn-danger btn-sm" onclick="return confirm(\'¿Seguro que desea borrar este libro?\');">Borrar <i class="fas fa-trash"></i></a>
              </center></td>';
        echo '</tr>';
    }
    exit;
}

// ---------- SALIDA HTML COMPLETA ----------
include ROOT_PATH . '/layout/admin/parte1.php';
$totalPaginas = ceil($totalRegistros / $limite);
?>

<div class="content-header">
  <div class="container-fluid">
    <h1>Listado de Libros Físicos</h1>

    <!-- Buscador + Selector + Botón Agregar -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form id="formFiltro" method="get" class="form-inline">
            <input  type="text"   name="busqueda" id="busqueda" placeholder="Buscar..." value="<?= htmlspecialchars($busqueda) ?>" class="form-control mr-2" autocomplete="off">
            <select name="limite" id="limite" class="form-control mr-2">
                <?php foreach ($limiteOpciones as $op): ?>
                    <option value="<?= $op ?>" <?= $limite == $op ? 'selected' : '' ?>>Mostrar <?= $op ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>

        <a href="create.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Agregar&nbsp;Libro
        </a>
    </div>

    <!-- Tabla -->
    <div class="card <?= !$libros ? 'bg-warning' : 'card-primary' ?>">
      <div class="card-header">
        <?= !$libros ? '<i class="fas fa-exclamation-circle"></i> Atención' : 'Libros' ?>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-sm w-100">
            <thead>
              <tr>
                <th>No.</th>
                <th>Código</th>
                <th>Área</th>
                <th>Autor</th>
                <th>Editorial</th>
                <th>Título</th>
                <th>No.Ficha</th>
                <th>Formato</th>
                <th>Ejemplares</th>
                <th>Ubicación</th>
                <th>Observaciones</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody id="tabla-cuerpo">
              <?php if (!$libros): ?>
                  <tr><td colspan="12" class="text-center text-dark font-weight-bold">
                      <i class="fas fa-exclamation-triangle"></i> Lo sentimos, no tenemos registros con la información que buscó.
                  </td></tr>
              <?php else:
                    $n = $offset + 1;
                    foreach ($libros as $l): ?>
                      <tr>
                        <td><?= $n++ ?></td>
                        <td><?= htmlspecialchars($l['codigo'])       ?></td>
                        <td><?= htmlspecialchars($l['area'])         ?></td>
                        <td><?= htmlspecialchars($l['autor'])        ?></td>
                        <td><?= htmlspecialchars($l['editorial'])    ?></td>
                        <td><?= htmlspecialchars($l['titulo'])       ?></td>
                        <td><?= htmlspecialchars($l['ficha'])        ?></td>
                        <td><?= htmlspecialchars($l['formato'])      ?></td>
                        <td><?= htmlspecialchars($l['ejemplares'])   ?></td>
                        <td><?= htmlspecialchars($l['ubicacion'])    ?></td>
                        <td><?= htmlspecialchars($l['observaciones'])?></td>
                        <td>
                          <center>
                            <a href="edit.php?id=<?= urlencode($l['id_libro']) ?>" class="btn btn-success btn-sm">Editar <i class="fas fa-pen"></i></a>
                            <a href="delete.php?id=<?= urlencode($l['id_libro']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que desea borrar este libro?');">Borrar <i class="fas fa-trash"></i></a>
                          </center>
                        </td>
                      </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Paginación -->
        <nav aria-label="Navegación de página">
          <ul class="pagination justify-content-center">
            <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
              <a class="page-link" href="?pagina=<?= $pagina-1 ?>&limite=<?= $limite ?>&busqueda=<?= urlencode($busqueda) ?>">Anterior</a>
            </li>
            <?php
            $maxLinks = 7;
            $ini = max(1, $pagina - intdiv($maxLinks,2));
            $fin = min($totalPaginas, $ini + $maxLinks - 1);
            if ($fin - $ini + 1 < $maxLinks) $ini = max(1, $fin - $maxLinks + 1);
            for ($i=$ini; $i<=$fin; $i++): ?>
              <li class="page-item <?= $i == $pagina ? 'active' : '' ?>">
                 <a class="page-link" href="?pagina=<?= $i ?>&limite=<?= $limite ?>&busqueda=<?= urlencode($busqueda) ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">
              <a class="page-link" href="?pagina=<?= $pagina+1 ?>&limite=<?= $limite ?>&busqueda=<?= urlencode($busqueda) ?>">Siguiente</a>
            </li>
          </ul>
        </nav>

      </div>
    </div>
  </div>
</div>

<!-- ---------- JS búsqueda en vivo ---------- -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
  let t;
  const cargar = (pagina=1)=>{
    $.get('<?= basename(__FILE__) ?>',
      {ajax:1,pagina,limite:$('#limite').val(),busqueda:$('#busqueda').val()},
      html => $('#tabla-cuerpo').html(html)
    );
  };
  $('#busqueda').on('input',()=>{ clearTimeout(t); t=setTimeout(()=>cargar(1),400); });
  $('#limite').on('change',()=>cargar(1));
});
</script>

<?php include ROOT_PATH . '/layout/admin/parte2.php'; ?>

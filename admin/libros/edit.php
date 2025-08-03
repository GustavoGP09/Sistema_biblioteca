<?php
include('../../app/config/config.php');
include('../../app/config/conexion.php');
include('../../layout/admin/sesion.php');
include('../../layout/admin/datos_sesion_user.php');
include('../../layout/admin/parte1.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: fisico.php');
    exit;
}

$id = $_GET['id'];

// Obtener datos del libro
$query = $pdo->prepare('SELECT * FROM tb_libros WHERE id_libro = :id AND estado = 1');
$query->bindParam(':id', $id, PDO::PARAM_INT);
$query->execute();
$libro = $query->fetch(PDO::FETCH_ASSOC);

if (!$libro) {
    echo "<div class='alert alert-danger'>Libro no encontrado.</div>";
    include('../../layout/admin/parte2.php');
    exit;
}

// Estilos para formulario y tabla con tono de precaución (amarillo)
echo <<<HTML
<style>
.table-warning-custom thead th {
  background-color: #ffc107 !important;  /* Amarillo "warning" */
  color: #212529 !important; /* texto oscuro */
}
.table-warning-custom tbody tr {
  background-color: #fff3cd; /* amarillo suave */
  color: #856404; /* texto marrón oscuro */
}
.table-warning-custom tbody tr:hover {
  background-color: #ffe8a1; /* amarillo más claro al hover */
}

.card-header.bg-primary {
  background-color: #ffc107 !important; /* amarillo bootstrap warning */
  color: #212529 !important;
  border-color: #ffc107 !important;
}
.btn-primary {
  background-color: #ffc107 !important;
  border-color: #ffc107 !important;
  color: #212529 !important;
}
.btn-primary:hover {
  background-color: #e0a800 !important;
  border-color: #d39e00 !important;
  color: #212529 !important;
}
</style>
HTML;
?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="mb-3">Editar libro: <?= htmlspecialchars($libro['titulo']) ?></h1>

      <?php if(isset($_SESSION['msj'])): ?>
        <script>
          Swal.fire('Aviso', '<?= htmlspecialchars($_SESSION['msj'], ENT_QUOTES) ?>', 'info');
        </script>
        <?php unset($_SESSION['msj']); ?>
      <?php endif; ?>

      <div class="card">
        <div class="card-header bg-primary text-white">
          Modifique la información que desee actualizar
        </div>
        <div class="card-body">
          <form action="controller_edit.php" method="post">

            <input type="hidden" name="id_libro" value="<?= $libro['id_libro'] ?>">
            <input type="hidden" name="codigo" value="<?= $libro['codigo'] ?>">

            <div class="form-row">
              <div class="form-group col-2">
                <label>No. de Libro</label>
                <input type="text" class="form-control" value="<?= $libro['codigo'] ?>" disabled>
              </div>

              <div class="form-group col-3">
                <label>Área <span class="text-danger">*</span></label>
                <select name="area" class="form-control" required>
                  <?php
                  $areas = $pdo->query('SELECT area FROM tb_areas WHERE estado = 1')->fetchAll(PDO::FETCH_COLUMN);
                  foreach ($areas as $area) {
                      $selected = ($area == $libro['area']) ? 'selected' : '';
                      echo "<option value=\"" . htmlspecialchars($area) . "\" $selected>" . htmlspecialchars($area) . "</option>";
                  }
                  ?>
                </select>
              </div>

              <div class="form-group col-3">
                <label>Autor <span class="text-danger">*</span></label>
                <select name="autor" class="form-control" required>
                  <?php
                  $autores = $pdo->query('SELECT autor FROM tb_autores WHERE estado = 1')->fetchAll(PDO::FETCH_COLUMN);
                  foreach ($autores as $autor) {
                      $selected = ($autor == $libro['autor']) ? 'selected' : '';
                      echo "<option value=\"" . htmlspecialchars($autor) . "\" $selected>" . htmlspecialchars($autor) . "</option>";
                  }
                  ?>
                </select>
              </div>

              <div class="form-group col-4">
                <label>Editorial <span class="text-danger">*</span></label>
                <select name="editorial" class="form-control" required>
                  <?php
                  $editoriales = $pdo->query('SELECT editorial FROM tb_editorial WHERE estado = 1')->fetchAll(PDO::FETCH_COLUMN);
                  foreach ($editoriales as $editorial) {
                      $selected = ($editorial == $libro['editorial']) ? 'selected' : '';
                      echo "<option value=\"" . htmlspecialchars($editorial) . "\" $selected>" . htmlspecialchars($editorial) . "</option>";
                  }
                  ?>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-4">
                <label>Título <span class="text-danger">*</span></label>
                <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($libro['titulo']) ?>" required>
              </div>

              <div class="form-group col-4">
                <label>No. Ficha</label>
                <input type="number" name="ficha" class="form-control" value="<?= htmlspecialchars($libro['ficha']) ?>">
              </div>

              <div class="form-group col-4">
                <label>Formato</label>
                <select name="formato" class="form-control">
                  <option value="Fisico" <?= $libro['formato'] == 'Fisico' ? 'selected' : '' ?>>Físico</option>
                  <option value="Digital" <?= $libro['formato'] == 'Digital' ? 'selected' : '' ?>>Digital</option>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-2">
                <label>Ejemplares</label>
                <input type="number" name="ejemplares" class="form-control" value="<?= htmlspecialchars($libro['ejemplares']) ?>">
              </div>

              <div class="form-group col-5">
                <label>Ubicación</label>
                <input type="text" name="ubicacion" class="form-control" value="<?= htmlspecialchars($libro['ubicacion']) ?>">
              </div>

              <div class="form-group col-5">
                <label>Observaciones</label>
                <input type="text" name="observaciones" class="form-control" value="<?= htmlspecialchars($libro['observaciones']) ?>">
              </div>
            </div>

            <div class="form-row mt-3">
              <div class="col-4 offset-4 text-center">
                <a href="fisico.php" class="btn btn-secondary mr-2">Cancelar</a>
                <button type="submit" class="btn btn-primary" onclick="return confirm('¿Confirma la actualización del libro?');">Actualizar libro</button>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('../../layout/admin/parte2.php'); ?>

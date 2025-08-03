<?php
include ('../../app/config/config.php');
include ('../../app/config/conexion.php');
include('../../layout/admin/sesion.php');
include('../../layout/admin/datos_sesion_user.php');
include ('../../layout/admin/parte1.php');

// Calcular siguiente código libro
$contador_id = $pdo->query('SELECT COUNT(*) FROM tb_libros WHERE estado = "1"')->fetchColumn() + 1;
?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="mb-3">Registro de un nuevo libro</h1>

      <?php if(isset($_SESSION['msj'])): ?>
        <script>
          Swal.fire('Éxito!', '<?= htmlspecialchars($_SESSION['msj'], ENT_QUOTES) ?>', 'success');
        </script>
        <?php unset($_SESSION['msj']); ?>
      <?php endif; ?>

      <div class="card">
        <div class="card-header bg-primary text-white">
          Llene la información con mucho cuidado
        </div>
        <div class="card-body">
          <form action="controller_create.php" method="post">

            <div class="form-row">
              <div class="form-group col-2">
                <label>No. de Libro</label>
                <input type="text" class="form-control" value="<?= $contador_id ?>" disabled>
                <input type="hidden" name="codigo" value="<?= $contador_id ?>">
              </div>

              <div class="form-group col-3">
                <label>Área <span class="text-danger">*</span></label>
                <div class="input-group">
                  <select name="area" class="form-control" required>
                    <?php
                    $areas = $pdo->query('SELECT area FROM tb_areas WHERE estado = "1"')->fetchAll(PDO::FETCH_COLUMN);
                    foreach($areas as $area) echo "<option>".htmlspecialchars($area)."</option>";
                    ?>
                  </select>
                  <div class="input-group-append">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">+</button>
                  </div>
                </div>
              </div>

              <div class="form-group col-3">
                <label>Autor <span class="text-danger">*</span></label>
                <div class="input-group">
                  <select name="autor" class="form-control" required>
                    <?php
                    $autores = $pdo->query('SELECT autor FROM tb_autores WHERE estado = "1"')->fetchAll(PDO::FETCH_COLUMN);
                    foreach($autores as $autor) echo "<option>".htmlspecialchars($autor)."</option>";
                    ?>
                  </select>
                  <div class="input-group-append">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal_autor">+</button>
                  </div>
                </div>
              </div>

              <div class="form-group col-4">
                <label>Editorial <span class="text-danger">*</span></label>
                <div class="input-group">
                  <select name="editorial" class="form-control" required>
                    <?php
                    $editoriales = $pdo->query('SELECT editorial FROM tb_editorial WHERE estado = "1"')->fetchAll(PDO::FETCH_COLUMN);
                    foreach($editoriales as $editorial) echo "<option>".htmlspecialchars($editorial)."</option>";
                    ?>
                  </select>
                  <div class="input-group-append">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal_editorial">+</button>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-4">
                <label>Título <span class="text-danger">*</span></label>
                <input type="text" name="titulo" class="form-control" required>
              </div>
              <div class="form-group col-4">
                <label>No. Ficha</label>
                <input type="number" name="ficha" class="form-control">
              </div>
              <div class="form-group col-4">
                <label>Formato</label>
                <select name="formato" class="form-control">
                  <option value="Fisico">Físico</option>
                  <option value="Digital">Digital</option>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-2">
                <label>Ejemplares</label>
                <input type="number" name="ejemplares" class="form-control">
              </div>
              <div class="form-group col-5">
                <label>Ubicación</label>
                <input type="text" name="ubicacion" class="form-control">
              </div>
              <div class="form-group col-5">
                <label>Observaciones</label>
                <input type="text" name="observaciones" class="form-control">
              </div>
            </div>

            <div class="form-row mt-3">
              <div class="col-4 offset-4 text-center">
                <a href="<?= $URL ?>/admin/" class="btn btn-secondary mr-2">Cancelar</a>
                <button type="submit" class="btn btn-primary" onclick="return confirm('Asegúrese de llenar la información correcta');">Registrar libro</button>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include ('../../layout/admin/parte2.php'); ?>

<!-- Modales para alta rápida -->

<!-- Modal Área -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="controller_area.php" method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Registro de área</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label>Nombre del área</label>
        <input type="text" name="area" class="form-control" required>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar área</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Autor -->
<div class="modal fade" id="exampleModal_autor" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="controller_autor.php" method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Registro de autor</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label>Nombre del autor/autora</label>
        <input type="text" name="autor" class="form-control" required>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar autor/autora</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Editorial -->
<div class="modal fade" id="exampleModal_editorial" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="controller_editorial.php" method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Registro de editorial</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label>Nombre de la editorial</label>
        <input type="text" name="editorial" class="form-control" required>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar editorial</button>
      </div>
    </form>
  </div>
</div>

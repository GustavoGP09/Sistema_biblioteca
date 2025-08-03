<?php
/* ────────────────  CARGA DE DEPENDENCIAS ──────────────── */
require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/conexion.php';

require_once __DIR__ . '/../../layout/admin/sesion.php';
require_once __DIR__ . '/../../layout/admin/datos_sesion_user.php';

/* ────────────────  VALIDAR ID POR GET ──────────────── */
if (empty($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: index.php?error=sin_id');
    exit;
}
$id_usuario = (int) $_GET['id'];

/* ────────────────  OBTENER DATOS DEL USUARIO ──────────────── */
$stmt = $pdo->prepare(
    "SELECT id_usuario, nombres, apellidos, ci, celular, email, cargo
     FROM tb_usuarios
     WHERE id_usuario = ? LIMIT 1"
);
$stmt->execute([$id_usuario]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    header('Location: index.php?error=usuario_no_encontrado');
    exit;
}

/* ────────────────  VARIABLES PARA EL FORMULARIO ──────────────── */
extract($usuario, EXTR_SKIP);   // crea $nombres, $apellidos, $ci, etc.
?>

<?php include __DIR__ . '/../../layout/admin/parte1.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edición del usuario</h1>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-warning text-dark">
                    Llene la información con mucho cuidado
                </div>

                <div class="card-body">
                    <form action="controller_edit.php" method="post">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Nombres</label>
                                <input  name="nombres"
                                        value="<?= htmlspecialchars($nombres) ?>"
                                        class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label>Apellidos</label>
                                <input  name="apellidos"
                                        value="<?= htmlspecialchars($apellidos) ?>"
                                        class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label>No. Matrícula</label>
                                <input  type="number" name="ci"
                                        value="<?= htmlspecialchars($ci) ?>"
                                        class="form-control" required>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label>Celular</label>
                                <input  type="number" name="celular"
                                        value="<?= htmlspecialchars($celular) ?>"
                                        class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label>Cargo</label>
                                <select name="cargo" class="form-control">
                                    <option selected value="<?= htmlspecialchars($cargo) ?>">
                                        <?= htmlspecialchars(ucfirst(strtolower($cargo))) ?>
                                    </option>
                                    <option value="ADMINISTRADOR">Administrador</option>
                                    <option value="DOCENTE">Docente</option>
                                    <option value="ESTUDIANTE">Estudiante</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-4">
                                <label>Correo electrónico</label>
                                <input  type="email" name="email"
                                        value="<?= htmlspecialchars($email) ?>"
                                        class="form-control" required>
                                <input type="hidden" name="id_usuario" value="<?= $id_usuario ?>">
                            </div>
                        </div>

                        <hr>
                        <div class="row">
                            <div class="col-md-4 offset-md-2">
                                <a href="<?= $URL . '/admin/usuarios'; ?>"
                                   class="btn btn-default btn-block">Cancelar</a>
                            </div>
                            <div class="col-md-4">
                                <button type="submit"
                                        class="btn btn-warning btn-block"
                                        onclick="return confirm('¿Confirmar actualización?');">
                                    Actualizar usuario
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/admin/parte2.php'; ?>

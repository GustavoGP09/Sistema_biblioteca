<?php
session_start();
if ($_SESSION['sesion_cargo'] !== 'Administrador') {
    header('Location: /admin/panel_bienvenida.php');
    exit;
}

include ('../../app/config/config.php');
include ('../../app/config/conexion.php');

include('../../layout/admin/sesion.php');
include('../../layout/admin/datos_sesion_user.php');

include ('../../layout/admin/parte1.php');

// Validar que el parámetro 'id' esté definido y sea numérico
if (empty($_GET['id']) || !ctype_digit($_GET['id'])) {
    echo "<div class='alert alert-danger m-4'>ID de usuario no válido.</div>";
    include ('../../layout/admin/parte2.php');
    exit;
}

$id_get = (int) $_GET['id'];

// Preparar la consulta con parámetro seguro
$query = $pdo->prepare("SELECT * FROM tb_usuarios WHERE id_usuario = :id LIMIT 1");
$query->execute(['id' => $id_get]);
$usuario = $query->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    echo "<div class='alert alert-warning m-4'>Usuario no encontrado.</div>";
    include ('../../layout/admin/parte2.php');
    exit;
}

$nombres = $usuario['nombres'];
$apellidos = $usuario['apellidos'];
$ci = $usuario['ci'];
$celular = $usuario['celular'];
$email = $usuario['email'];
$cargo = $usuario['cargo'];
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Eliminación del usuario</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->

            <div class="card">
                <div class="card-header" style="background-color: #d92005;color: #ffffff">
                    ¿Desea eliminar al usuario de la base de datos?
                </div>
                <div class="card-body">
                    <form action="controller_delete.php" method="post">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombres</label>
                                    <input type="text" name="nombres" value="<?= htmlspecialchars($nombres) ?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Apellidos</label>
                                    <input type="text" name="apellidos" value="<?= htmlspecialchars($apellidos) ?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Carnet de Identidad</label>
                                    <input type="number" name="ci" class="form-control" value="<?= htmlspecialchars($ci) ?>" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Celular</label>
                                    <input type="number" name="celular" value="<?= htmlspecialchars($celular) ?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Cargo</label>
                                    <select name="cargo" class="form-control" disabled>
                                        <option value="<?= htmlspecialchars($cargo) ?>"><?= htmlspecialchars($cargo) ?></option>
                                        <option value="ADMINISTRADOR">ADMINISTRADOR</option>
                                        <option value="DOCENTE">DOCENTE</option>
                                        <option value="ESTUDIANTE">ESTUDIANTE</option>
                                        <option value="PUBLICO">PÚBLICO</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Correo electrónico</label>
                                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" class="form-control" disabled>
                                    <input type="hidden" name="id_usuario" value="<?= $id_get ?>">
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-4">
                                <center>
                                    <a href="<?= $URL."/admin/usuarios"; ?>" class="btn btn-default btn-block">Cancelar</a>
                                </center>
                            </div>
                            <div class="col-md-4">
                                <center>
                                    <button type="submit" onclick="return confirm('¿Deseas eliminar este registro de la base de datos?');" class="btn btn-danger btn-block">Eliminar usuario</button>
                                </center>
                            </div>
                            <div class="col-md-2"></div>
                        </div>
                    </form>
                </div>
            </div>

        </div><!-- /.container-fluid -->
    </div>
</div>

<?php include ('../../layout/admin/parte2.php'); ?>

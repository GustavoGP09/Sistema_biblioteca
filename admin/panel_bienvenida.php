<?php
/* ───────────────────────── SESIÓN ───────────────────────── */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ─────────────── VARIABLES BÁSICAS DE SESIÓN ────────────── */
$email_sesion = $_SESSION['sesion_email'] ?? '';

/* ───────────────────────── CONEXIÓN ─────────────────────── */
if ($email_sesion) {
    // Cargar constantes y conexión PDO
    require_once __DIR__ . '/../app/config/config.php';
    require_once __DIR__ . '/../app/config/conexion.php';   // define $pdo

    /* ─────────────── CONSULTA DE DATOS DEL USUARIO ────────────── */
    $stmt = $pdo->prepare(
        "SELECT nombres, apellidos, ci, celular, cargo, email
         FROM tb_usuarios
         WHERE email = ? AND estado = '1'
         LIMIT 1"
    );
    $stmt->execute([$email_sesion]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    /* ─────────────── ASIGNAR VARIABLES PARA LA VISTA ───────────── */
    if ($usuario) {
        $sesion_nombres  = $usuario['nombres'];
        $sesion_apellidos = $usuario['apellidos'];
        $sesion_ci       = $usuario['ci'];
        $sesion_celular  = $usuario['celular'];
        $sesion_cargo    = $usuario['cargo'];
        $email_sesion    = $usuario['email']; // puede actualizar por si hay mayúsculas/minúsculas distintas
    }
}
?>

<div class="content-header">
    <div class="container-fluid">

        <div class="row mb-4">
            <div class="col-md-12 text-center">
                <h2 class="text-primary">
                    <i class="fas fa-user-shield"></i> Bienvenido al Panel Administrativo
                </h2>
                <p class="text-muted">Aquí puedes ver los datos de tu sesión actual</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-gradient-primary text-white">
                        <i class="fas fa-id-badge"></i> Datos de Sesión
                    </div>
                    <div class="card-body p-4">
                        <table class="table table-bordered table-hover table-striped mb-0">
                            <tbody>
                                <tr>
                                    <th class="w-50">Nombres</th>
                                    <td><?= $sesion_nombres  ?? '<span class="text-danger">No definido</span>' ?></td>
                                </tr>
                                <tr>
                                    <th>Apellidos</th>
                                    <td><?= $sesion_apellidos ?? '<span class="text-danger">No definido</span>' ?></td>
                                </tr>
                                <tr>
                                    <th>No. matrícula</th>
                                    <td><?= $sesion_ci ?? '<span class="text-danger">No definido</span>' ?></td>
                                </tr>
                                <tr>
                                    <th>Celular</th>
                                    <td><?= $sesion_celular ?? '<span class="text-danger">No definido</span>' ?></td>
                                </tr>
                                <tr>
                                    <th>Cargo</th>
                                    <td><span class="badge badge-info"><?= $sesion_cargo ?? 'Sin cargo' ?></span></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><?= $email_sesion ?? '<span class="text-danger">No definido</span>' ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-muted">Último acceso: <?= date('d/m/Y H:i') ?></small>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /.container-fluid -->
</div><!-- /.content-header -->

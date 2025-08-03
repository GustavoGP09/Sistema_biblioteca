<?php
session_start();
include(__DIR__ . '/../app/config/config.php');
include(__DIR__ . '/../app/config/conexion.php');

$error = ''; // Inicializamos variable para errores

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = "Por favor, ingrese email y contraseña.";
    } else {
        try {
            $sql = "SELECT * FROM tb_usuarios WHERE email = ? AND estado = '1'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$usuario) {
                $error = "Usuario no encontrado o inactivo.";
            } elseif (!password_verify($password, $usuario['password'])) {
                $error = "Contraseña incorrecta.";
            } else {
                // Éxito
                $_SESSION['sesion_email'] = $usuario['email'];
                $_SESSION['sesion_nombres'] = $usuario['nombres'];
                $_SESSION['sesion_apellidos'] = $usuario['apellidos'];
                $_SESSION['sesion_cargo'] = $usuario['cargo'];
                $_SESSION['sesion_ci'] = $usuario['ci'];
                $_SESSION['sesion_celular'] = $usuario['celular'];
                header("Location: index.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Error en la base de datos: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Biblioteca</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/sis_biblioteca/admin/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/sis_biblioteca/admin/assets/adminlte/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="/sis_biblioteca/admin/assets/css/style.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="card card-outline card-primary shadow">
        <div class="card-header text-center">
            <a href="#" class="h3"><b>Biblioteca</b> Web</a>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Hola, bienvenido al sistema de biblioteca</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Correo electrónico" required value="<?= htmlspecialchars($email ?? '') ?>">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope text-primary"></span>
                        </div>
                    </div>
                </div>
                <div class="input-group mb-4">
                    <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock text-primary"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-sign-in-alt"></i> Ingresar
                        </button>
                    </div>
                    <div class="col-6">
                        <a href="#" class="btn btn-danger btn-block">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="/sis_biblioteca/admin/assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="/sis_biblioteca/admin/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/sis_biblioteca/admin/assets/adminlte/dist/js/adminlte.min.js"></script>
</body>
</html>

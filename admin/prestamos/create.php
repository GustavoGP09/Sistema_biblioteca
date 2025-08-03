<?php
session_start();
require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/conexion.php';
require_once __DIR__ . '/../../layout/admin/sesion.php';
require_once __DIR__ . '/../../layout/admin/datos_sesion_user.php';

$mensaje = '';
$error = false;

// Manejo AJAX
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json');
    $tipo = $_GET['tipo'] ?? '';
    $query = trim($_GET['query'] ?? '');

    if ($tipo === 'libro') {
        $stmt = $pdo->prepare("SELECT id_libro, codigo, titulo, autor FROM tb_libros WHERE estado = '1' AND (codigo LIKE :q OR titulo LIKE :q OR autor LIKE :q) LIMIT 10");
        $stmt->execute([':q' => "%$query%"]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } elseif ($tipo === 'usuario') {
        $stmt = $pdo->prepare("SELECT id_usuario, nombres, apellidos, ci FROM tb_usuarios WHERE estado = '1' AND (nombres LIKE :q OR apellidos LIKE :q OR ci LIKE :q) LIMIT 10");
        $stmt->execute([':q' => "%$query%"]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    exit;
}

// Procesar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_libro = $_POST['id_libro'] ?? '';
    $id_usuario = $_POST['id_usuario'] ?? '';
    $fecha_limite = $_POST['fecha_limite'] ?? '';

    if (!$id_libro || !$id_usuario || !$fecha_limite) {
        $mensaje = "Todos los campos son obligatorios.";
        $error = true;
    } else {
        $stmtLibro = $pdo->prepare("SELECT estado FROM tb_libros WHERE id_libro = :id_libro");
        $stmtLibro->execute([':id_libro' => $id_libro]);
        $libro = $stmtLibro->fetch(PDO::FETCH_ASSOC);

        if (!$libro) {
            $mensaje = "El libro no existe.";
            $error = true;
        } elseif ($libro['estado'] != '1') {
            $mensaje = "El libro no está disponible.";
            $error = true;
        } else {
            try {
                $pdo->beginTransaction();

                $fecha_prestamo = date('Y-m-d H:i:s');
                $stmtInsert = $pdo->prepare("INSERT INTO tb_prestamos (id_libro, id_usuario, fecha_prestamo, fecha_limite_devolucion, estado, fyh_creacion) VALUES (:id_libro, :id_usuario, :fecha_prestamo, :fecha_limite, 'prestado', NOW())");
                $stmtInsert->execute([
                    ':id_libro' => $id_libro,
                    ':id_usuario' => $id_usuario,
                    ':fecha_prestamo' => $fecha_prestamo,
                    ':fecha_limite' => $fecha_limite,
                ]);

                $pdo->prepare("UPDATE tb_libros SET estado = '0' WHERE id_libro = :id_libro")
                    ->execute([':id_libro' => $id_libro]);

                $pdo->commit();
                $_SESSION['msj'] = "Préstamo registrado correctamente.";
                header('Location: index.php');
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $mensaje = "Error al registrar: " . $e->getMessage();
                $error = true;
            }
        }
    }
}

include __DIR__ . '/../../layout/admin/parte1.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1>Registrar Préstamo</h1>

            <?php if ($mensaje): ?>
                <div class="alert <?= $error ? 'alert-danger' : 'alert-success' ?>"><?= htmlspecialchars($mensaje) ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off">
                <div class="form-group">
                    <label>Buscar Libro</label>
                    <input type="text" id="busqueda_libro" class="form-control" placeholder="Código, título o autor" required>
                    <input type="hidden" name="id_libro" id="id_libro">
                    <div id="resultados_libro" class="border mt-1" style="max-height: 150px; overflow-y:auto;"></div>
                </div>

                <div class="form-group">
                    <label>Buscar Usuario</label>
                    <input type="text" id="busqueda_usuario" class="form-control" placeholder="Nombre o CI" required>
                    <input type="hidden" name="id_usuario" id="id_usuario">
                    <div id="resultados_usuario" class="border mt-1" style="max-height: 150px; overflow-y:auto;"></div>
                </div>

                <div class="form-group">
                    <label>Fecha de préstamo</label>
                    <input type="text" class="form-control" value="<?= date('d/m/Y H:i:s') ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Fecha límite de devolución</label>
                    <input type="date" name="fecha_limite" class="form-control" min="<?= date('Y-m-d') ?>" required>
                </div>

                <button type="submit" class="btn btn-success">Registrar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const debounce = (func, delay = 300) => {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => func(...args), delay);
        };
    };

    const buscar = (tipo, query, contenedor, hiddenInput) => {
        if (query.length < 2) {
            contenedor.innerHTML = '';
            hiddenInput.value = '';
            return;
        }

        fetch(`create.php?ajax=1&tipo=${tipo}&query=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                contenedor.innerHTML = '';
                if (data.length === 0) {
                    contenedor.innerHTML = '<div class="p-2">No encontrado</div>';
                    return;
                }
                data.forEach(item => {
                    const div = document.createElement('div');
                    div.className = 'p-2 border-bottom';
                    div.style.cursor = 'pointer';
                    div.textContent = tipo === 'libro'
                        ? `${item.codigo} - ${item.titulo} (${item.autor})`
                        : `${item.nombres} ${item.apellidos} (CI: ${item.ci})`;
                    div.onclick = () => {
                        if (tipo === 'libro') {
                            document.getElementById('busqueda_libro').value = div.textContent;
                            hiddenInput.value = item.id_libro;
                        } else {
                            document.getElementById('busqueda_usuario').value = div.textContent;
                            hiddenInput.value = item.id_usuario;
                        }
                        contenedor.innerHTML = '';
                    };
                    contenedor.appendChild(div);
                });
            });
    };

    const inputLibro = document.getElementById('busqueda_libro');
    const resultadosLibro = document.getElementById('resultados_libro');
    const idLibro = document.getElementById('id_libro');

    const inputUsuario = document.getElementById('busqueda_usuario');
    const resultadosUsuario = document.getElementById('resultados_usuario');
    const idUsuario = document.getElementById('id_usuario');

    inputLibro.addEventListener('input', debounce(() => {
        buscar('libro', inputLibro.value.trim(), resultadosLibro, idLibro);
    }));

    inputUsuario.addEventListener('input', debounce(() => {
        buscar('usuario', inputUsuario.value.trim(), resultadosUsuario, idUsuario);
    }));
});
</script>

<?php include __DIR__ . '/../../layout/admin/parte2.php'; ?>

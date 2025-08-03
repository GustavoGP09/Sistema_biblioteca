<?php
require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/conexion.php';

require_once __DIR__ . '/../../layout/admin/sesion.php';
require_once __DIR__ . '/../../layout/admin/datos_sesion_user.php';

include __DIR__ . '/../../layout/admin/parte1.php';

$sql = "
SELECT
    p.id_prestamo,
    l.codigo AS codigo_libro,
    l.titulo,
    u.nombres,
    u.apellidos,
    u.ci,
    p.fecha_prestamo,
    p.fecha_limite_devolucion,
    p.fecha_devolucion_real,
    p.estado
FROM tb_prestamos p
INNER JOIN tb_libros l ON p.id_libro = l.id_libro
INNER JOIN tb_usuarios u ON p.id_usuario = u.id_usuario
ORDER BY p.fecha_prestamo DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$prestamos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="m-0 text-dark">Gestión de Préstamos</h1>
                <a href="create.php" class="btn btn-warning">
                    <i class="fas fa-plus"></i> Registrar Préstamo
                </a>
            </div>

            <div class="card border-warning">
                <div class="card-header bg-warning text-white">
                    Lista de préstamos registrados
                </div>
                <div class="card-body table-responsive p-0" style="max-height: 500px;">
                    <table class="table table-bordered table-hover table-striped mb-0">
                        <thead class="bg-warning text-white sticky-top">
                            <tr>
                                <th>ID</th>
                                <th>Código Libro</th>
                                <th>Título</th>
                                <th>Usuario</th>
                                <th>Matrícula</th>
                                <th>Fecha Préstamo</th>
                                <th>Fecha Límite</th>
                                <th>Fecha Devolución Real</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($prestamos)): ?>
                                <tr><td colspan="10" class="text-center">No hay préstamos registrados.</td></tr>
                            <?php else: ?>
                                <?php foreach ($prestamos as $prestamo): ?>
                                    <?php 
                                        $estado = strtolower($prestamo['estado']);
                                        $badgeClass = match ($estado) {
                                            'prestado' => 'badge badge-warning',
                                            'devuelto' => 'badge badge-success',
                                            'atrasado' => 'badge badge-danger',
                                            default => 'badge badge-secondary',
                                        };
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($prestamo['id_prestamo']) ?></td>
                                        <td><?= htmlspecialchars($prestamo['codigo_libro']) ?></td>
                                        <td><?= htmlspecialchars($prestamo['titulo']) ?></td>
                                        <td><?= htmlspecialchars($prestamo['nombres'] . ' ' . $prestamo['apellidos']) ?></td>
                                        <td><?= htmlspecialchars($prestamo['ci']) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($prestamo['fecha_prestamo'])) ?></td>
                                        <td><?= date('d/m/Y', strtotime($prestamo['fecha_limite_devolucion'])) ?></td>
                                        <td>
                                            <?= $prestamo['fecha_devolucion_real'] 
                                                ? date('d/m/Y H:i', strtotime($prestamo['fecha_devolucion_real'])) 
                                                : '<span class="text-danger font-weight-bold">No devuelto</span>' ?>
                                        </td>
                                        <td><span class="<?= $badgeClass ?>"><?= ucfirst($estado) ?></span></td>
                                        <td>
                                            <?php if ($estado !== 'devuelto'): ?>
                                                <a href="devolucion.php?id=<?= urlencode($prestamo['id_prestamo']) ?>" 
                                                   class="btn btn-sm btn-outline-success"
                                                   onclick="return confirm('¿Confirmar devolución del préstamo?');"
                                                   title="Registrar devolución">
                                                   <i class="fas fa-undo"></i> Devolver
                                                </a>
                                            <?php else: ?>
                                                <span class="text-success font-weight-bold">Devuelto</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/admin/parte2.php'; ?>

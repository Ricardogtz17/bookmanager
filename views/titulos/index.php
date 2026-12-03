<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$titulos = (new Titulo($db))->getAll();

$mensajes = [
    'creado'      => 'Título creado correctamente.',
    'actualizado' => 'Título actualizado correctamente.',
    'eliminado'   => 'Título eliminado correctamente.',
];
$msg = $mensajes[$_GET['msg'] ?? ''] ?? null;

$tituloPagina = 'Títulos';
$menuActivo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<?php if ($msg): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Listado de títulos</h5>
        <a href="crear.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nuevo título</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th><th>Título</th><th>Tipo</th><th>Editorial</th>
                    <th class="text-end">Precio</th><th class="text-end">Ventas</th>
                    <th>Publicación</th><th>Contrato</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($titulos as $t): ?>
                <tr>
                    <td><?= e($t['id_titulo']) ?></td>
                    <td><?= e($t['titulo']) ?></td>
                    <td><?= e($t['tipo']) ?></td>
                    <td><?= e($t['nombre_pub'] ?? '—') ?></td>
                    <td class="text-end"><?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '—' ?></td>
                    <td class="text-end"><?= $t['total_ventas'] !== null ? number_format((int) $t['total_ventas']) : '—' ?></td>
                    <td><?= e(substr($t['fecha_pub'], 0, 10)) ?></td>
                    <td><?= $t['contrato'] === '1' ? 'Sí' : 'No' ?></td>
                    <td class="text-end text-nowrap">
                        <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>"
                           class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>"
                           class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($titulos)): ?>
                <tr><td colspan="9" class="text-center text-muted">No hay títulos registrados.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
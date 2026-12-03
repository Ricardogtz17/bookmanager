<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendas = (new Tienda($db))->getAll();

$mensajes = [
    'creado'      => 'Tienda creada correctamente.',
    'actualizado' => 'Tienda actualizada correctamente.',
    'eliminado'   => 'Tienda eliminada correctamente.',
];
$msg = $mensajes[$_GET['msg'] ?? ''] ?? null;

$tituloPagina = 'Tiendas';
$menuActivo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<?php if ($msg): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Listado de tiendas</h5>
        <a href="crear.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nueva tienda</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th>
                    <th>Estado</th><th>País</th><th>Cód. postal</th><th>Términos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tiendas as $t): ?>
                <tr>
                    <td><?= e($t['id_tienda']) ?></td>
                    <td><?= e($t['nombre_tienda']) ?></td>
                    <td><?= e($t['direcc_tienda']) ?></td>
                    <td><?= e($t['ciudad']) ?></td>
                    <td><?= e($t['estado']) ?></td>
                    <td><?= e($t['pais']) ?></td>
                    <td><?= e($t['cod_postal']) ?></td>
                    <td><?= e($t['terminos']) ?></td>
                    <td class="text-end">
                        <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>"
                           class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>"
                           class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($tiendas)): ?>
                <tr><td colspan="9" class="text-center text-muted">No hay tiendas registradas.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
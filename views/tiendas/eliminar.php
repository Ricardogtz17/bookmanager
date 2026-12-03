<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$modelo = new Tienda($db);

$id = $_GET['id'] ?? ($_POST['id_tienda'] ?? '');
$t = $modelo->getById($id);
if (!$t) {
    header('Location: index.php');
    exit;
}

// La eliminación solo se ejecuta por POST (tras confirmar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modelo->delete($id);
    header('Location: index.php?msg=eliminado');
    exit;
}

$tituloPagina = 'Eliminar tienda';
$menuActivo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="card border-danger">
    <div class="card-body">
        <p class="fs-5">¿Seguro que deseas eliminar la tienda
           <strong><?= e($t['nombre_tienda']) ?></strong> (ID <?= e($t['id_tienda']) ?>)?</p>
        <p class="text-muted">Esta acción no se puede deshacer.</p>
        <form method="POST">
            <input type="hidden" name="id_tienda" value="<?= e($t['id_tienda']) ?>">
            <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
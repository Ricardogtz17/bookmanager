<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$modelo = new Titulo($db);

$id = $_GET['id'] ?? ($_POST['id_titulo'] ?? '');
$t = $modelo->getById($id);
if (!$t) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modelo->delete($id);
    header('Location: index.php?msg=eliminado');
    exit;
}

$tituloPagina = 'Eliminar título';
$menuActivo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="card border-danger">
    <div class="card-body">
        <p class="fs-5">¿Seguro que deseas eliminar el título
           <strong><?= e($t['titulo']) ?></strong> (ID <?= e($t['id_titulo']) ?>)?</p>
        <p class="text-muted">Esta acción no se puede deshacer.</p>
        <form method="POST">
            <input type="hidden" name="id_titulo" value="<?= e($t['id_titulo']) ?>">
            <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$modelo = new Tienda($db);

$id = $_GET['id'] ?? '';
$t = $modelo->getById($id);
if (!$t) {
    header('Location: index.php');
    exit;
}

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errores = $modelo->validar($_POST, false);
    if (empty($errores)) {
        $modelo->update($id, $_POST);
        header('Location: index.php?msg=actualizado');
        exit;
    }
    $t = array_merge($t, $_POST);
    $t['id_tienda'] = $id;
}

$esNuevo      = false;
$tituloPagina = 'Editar tienda';
$menuActivo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-body">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
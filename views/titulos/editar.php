<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$modelo = new Titulo($db);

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
    $t['id_titulo'] = $id;
}

$publicadores = $modelo->getPublicadores();
$tipos        = $modelo->getTipos();
$esNuevo      = false;
$tituloPagina = 'Editar título';
$menuActivo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-body">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
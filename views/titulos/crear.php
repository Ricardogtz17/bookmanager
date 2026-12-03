<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$modelo = new Titulo($db);
$errores = [];
$t = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = $_POST;
    $errores = $modelo->validar($_POST, true);
    if (empty($errores)) {
        $modelo->create($_POST);
        header('Location: index.php?msg=creado');
        exit;
    }
}

$publicadores = $modelo->getPublicadores();
$tipos        = $modelo->getTipos();
$esNuevo      = true;
$tituloPagina = 'Nuevo título';
$menuActivo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-body">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
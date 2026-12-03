<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$modelo = new Tienda($db);
$errores = [];
$t = [];

// El POST se procesa ANTES de imprimir HTML para poder redirigir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = $_POST;
    $errores = $modelo->validar($_POST, true);
    if (empty($errores)) {
        $modelo->create($_POST);
        header('Location: index.php?msg=creado');
        exit;
    }
}

$esNuevo      = true;
$tituloPagina = 'Nueva tienda';
$menuActivo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-body">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
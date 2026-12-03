<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();
$totalTiendas = count((new Tienda($db))->getAll());
$totalTitulos = count((new Titulo($db))->getAll());

$tituloPagina = 'Inicio';
$menuActivo   = 'inicio';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
    <div class="col-md-4">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= $totalTiendas ?></h3>
                <p>Tiendas registradas</p>
            </div>
            <a href="<?= BASE_URL ?>/views/tiendas/index.php"
               class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">
                Ver tiendas <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3><?= $totalTitulos ?></h3>
                <p>Títulos registrados</p>
            </div>
            <a href="<?= BASE_URL ?>/views/titulos/index.php"
               class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">
                Ver títulos <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
</div>
<p class="text-muted">Bienvenido a BookManager, el sistema de gestión de la librería.</p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
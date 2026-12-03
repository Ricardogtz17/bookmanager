<?php  ?>
<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errores as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" novalidate>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">ID de tienda</label>
            <input type="text" name="id_tienda" class="form-control" maxlength="4"
                   value="<?= e($t['id_tienda'] ?? '') ?>" <?= $esNuevo ? '' : 'readonly' ?>>
        </div>
        <div class="col-md-9">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre_tienda" class="form-control" maxlength="40"
                   value="<?= e($t['nombre_tienda'] ?? '') ?>">
        </div>
        <div class="col-md-12">
            <label class="form-label">Dirección</label>
            <input type="text" name="direcc_tienda" class="form-control" maxlength="40"
                   value="<?= e($t['direcc_tienda'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Ciudad</label>
            <input type="text" name="ciudad" class="form-control" maxlength="15"
                   value="<?= e($t['ciudad'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Estado</label>
            <input type="text" name="estado" class="form-control" maxlength="2"
                   value="<?= e($t['estado'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">País</label>
            <input type="text" name="pais" class="form-control" maxlength="3"
                   value="<?= e($t['pais'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Cód. postal</label>
            <input type="text" name="cod_postal" class="form-control" maxlength="5"
                   value="<?= e($t['cod_postal'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Términos</label>
            <input type="text" name="terminos" class="form-control" maxlength="6"
                   value="<?= e($t['terminos'] ?? '') ?>">
        </div>
    </div>
    <div class="mt-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
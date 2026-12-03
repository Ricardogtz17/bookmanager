<?php /* Espera: $t, $esNuevo, $errores, $publicadores, $tipos */ ?>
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
            <label class="form-label">ID del título</label>
            <input type="text" name="id_titulo" class="form-control" maxlength="6"
                   value="<?= e($t['id_titulo'] ?? '') ?>" <?= $esNuevo ? '' : 'readonly' ?>>
        </div>
        <div class="col-md-9">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" maxlength="60"
                   value="<?= e($t['titulo'] ?? '') ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label">Editorial</label>
            <select name="id_pub" class="form-select">
                <option value="">-- Selecciona --</option>
                <?php foreach ($publicadores as $p): ?>
                    <option value="<?= e($p['id_pub']) ?>"
                        <?= ($t['id_pub'] ?? '') === $p['id_pub'] ? 'selected' : '' ?>>
                        <?= e($p['nombre_pub']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tipo</label>
            <input type="text" name="tipo" class="form-control" maxlength="15" list="lista-tipos"
                   value="<?= e($t['tipo'] ?? '') ?>">
            <datalist id="lista-tipos">
                <?php foreach ($tipos as $tp): ?>
                    <option value="<?= e($tp) ?>">
                <?php endforeach; ?>
            </datalist>
        </div>
        <div class="col-md-4">
            <label class="form-label">Fecha de publicación</label>
            <input type="date" name="fecha_pub" class="form-control"
                   value="<?= e(substr($t['fecha_pub'] ?? '', 0, 10)) ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control"
                   value="<?= e($t['precio'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Avance</label>
            <input type="number" step="0.01" name="avance" class="form-control"
                   value="<?= e($t['avance'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Total de ventas</label>
            <input type="number" step="1" name="total_ventas" class="form-control"
                   value="<?= e($t['total_ventas'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Contrato</label>
            <select name="contrato" class="form-select">
                <option value="">-- Selecciona --</option>
                <option value="1" <?= ($t['contrato'] ?? '') === '1' ? 'selected' : '' ?>>Sí</option>
                <option value="0" <?= ($t['contrato'] ?? '') === '0' ? 'selected' : '' ?>>No</option>
            </select>
        </div>

        <div class="col-md-12">
            <label class="form-label">Notas</label>
            <textarea name="notas" class="form-control" rows="3" maxlength="255"><?= e($t['notas'] ?? '') ?></textarea>
        </div>
    </div>
    <div class="mt-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
<?php
/** Formulario compartido por crear.php y editar.php. Requiere $datos, $errores y $modo ('crear'|'editar'). */
$campoError = function (string $campo) use ($errores): string {
    return isset($errores[$campo]) ? ' is-invalid' : '';
};
$msgError = function (string $campo) use ($errores): string {
    return isset($errores[$campo]) ? '<div class="invalid-feedback">' . e($errores[$campo]) . '</div>' : '';
};
?>
<?php if (isset($errores['_general'])): ?>
    <div class="alert alert-danger"><?= e($errores['_general']) ?></div>
<?php endif; ?>

<form method="post" novalidate>
    <?= csrfCampo() ?>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label" for="id_tienda">Código</label>
            <input type="text" class="form-control<?= $campoError('id_tienda') ?>" id="id_tienda" name="id_tienda"
                   maxlength="4" value="<?= e($datos['id_tienda'] ?? '') ?>" <?= $modo === 'editar' ? 'readonly' : 'required' ?>>
            <?= $msgError('id_tienda') ?>
            <div class="form-text"><?= $modo === 'editar' ? 'El código no se puede cambiar.' : 'Hasta 4 letras o números.' ?></div>
        </div>
        <div class="col-md-9">
            <label class="form-label" for="nombre_tienda">Nombre de la tienda</label>
            <input type="text" class="form-control<?= $campoError('nombre_tienda') ?>" id="nombre_tienda" name="nombre_tienda"
                   maxlength="40" value="<?= e($datos['nombre_tienda'] ?? '') ?>" required>
            <?= $msgError('nombre_tienda') ?>
        </div>
        <div class="col-12">
            <label class="form-label" for="direcc_tienda">Dirección</label>
            <input type="text" class="form-control<?= $campoError('direcc_tienda') ?>" id="direcc_tienda" name="direcc_tienda"
                   maxlength="40" value="<?= e($datos['direcc_tienda'] ?? '') ?>" required>
            <?= $msgError('direcc_tienda') ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="ciudad">Ciudad</label>
            <input type="text" class="form-control<?= $campoError('ciudad') ?>" id="ciudad" name="ciudad"
                   maxlength="15" value="<?= e($datos['ciudad'] ?? '') ?>" required>
            <?= $msgError('ciudad') ?>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label" for="estado">Estado</label>
            <input type="text" class="form-control<?= $campoError('estado') ?>" id="estado" name="estado"
                   maxlength="2" value="<?= e($datos['estado'] ?? '') ?>" placeholder="FL" required>
            <?= $msgError('estado') ?>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label" for="pais">País</label>
            <input type="text" class="form-control<?= $campoError('pais') ?>" id="pais" name="pais"
                   maxlength="3" value="<?= e($datos['pais'] ?? '') ?>" placeholder="USA" required>
            <?= $msgError('pais') ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="cod_postal">Código postal</label>
            <input type="text" class="form-control<?= $campoError('cod_postal') ?>" id="cod_postal" name="cod_postal"
                   maxlength="5" value="<?= e($datos['cod_postal'] ?? '') ?>" required>
            <?= $msgError('cod_postal') ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="terminos">Términos de pago</label>
            <select class="form-select<?= $campoError('terminos') ?>" id="terminos" name="terminos" required>
                <?php foreach (Tienda::TERMINOS as $opcion): ?>
                    <option value="<?= e($opcion) ?>" <?= ($datos['terminos'] ?? '') === $opcion ? 'selected' : '' ?>><?= e($opcion) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $msgError('terminos') ?>
            <div class="form-text">Net 30 = la tienda paga a 30 días.</div>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-pool"><i class="bi bi-check-lg"></i> <?= $modo === 'editar' ? 'Guardar cambios' : 'Crear tienda' ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>

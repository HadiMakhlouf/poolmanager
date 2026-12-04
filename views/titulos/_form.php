<?php
/** Formulario compartido por crear.php y editar.php. Requiere $datos, $errores, $modo y $publicadores. */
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
            <label class="form-label" for="id_titulo">Código</label>
            <input type="text" class="form-control<?= $campoError('id_titulo') ?>" id="id_titulo" name="id_titulo"
                   maxlength="6" value="<?= e($datos['id_titulo'] ?? '') ?>" <?= $modo === 'editar' ? 'readonly' : 'required' ?>>
            <?= $msgError('id_titulo') ?>
            <div class="form-text"><?= $modo === 'editar' ? 'El código no se puede cambiar.' : 'Hasta 6 letras o números.' ?></div>
        </div>
        <div class="col-md-9">
            <label class="form-label" for="titulo">Nombre del producto</label>
            <input type="text" class="form-control<?= $campoError('titulo') ?>" id="titulo" name="titulo"
                   maxlength="60" value="<?= e($datos['titulo'] ?? '') ?>" required>
            <?= $msgError('titulo') ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="tipo">Tipo</label>
            <select class="form-select<?= $campoError('tipo') ?>" id="tipo" name="tipo" required>
                <option value="">Selecciona un tipo…</option>
                <?php foreach (Titulo::TIPOS as $valor => $etiqueta): ?>
                    <option value="<?= e($valor) ?>" <?= ($datos['tipo'] ?? '') === $valor ? 'selected' : '' ?>><?= e($etiqueta) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $msgError('tipo') ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="id_pub">Fabricante</label>
            <select class="form-select<?= $campoError('id_pub') ?>" id="id_pub" name="id_pub" required>
                <option value="">Selecciona un fabricante…</option>
                <?php foreach ($publicadores as $pub): ?>
                    <option value="<?= e($pub['id_pub']) ?>" <?= ($datos['id_pub'] ?? '') === $pub['id_pub'] ? 'selected' : '' ?>>
                        <?= e($pub['nombre_pub']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $msgError('id_pub') ?>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="precio">Precio de venta ($)</label>
            <input type="number" step="0.01" min="0" class="form-control<?= $campoError('precio') ?>" id="precio" name="precio"
                   value="<?= e($datos['precio'] ?? '') ?>" required>
            <?= $msgError('precio') ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="avance">Costo unitario ($)</label>
            <input type="number" step="0.01" min="0" class="form-control<?= $campoError('avance') ?>" id="avance" name="avance"
                   value="<?= e($datos['avance'] ?? '') ?>">
            <?= $msgError('avance') ?>
            <div class="form-text">Lo que paga la tienda al fabricante.</div>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="total_ventas">Unidades vendidas</label>
            <input type="number" step="1" min="0" class="form-control<?= $campoError('total_ventas') ?>" id="total_ventas" name="total_ventas"
                   value="<?= e($datos['total_ventas'] ?? '') ?>">
            <?= $msgError('total_ventas') ?>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="fecha_pub">Fecha de ingreso</label>
            <input type="date" class="form-control<?= $campoError('fecha_pub') ?>" id="fecha_pub" name="fecha_pub"
                   value="<?= e($datos['fecha_pub'] ?? '') ?>" required>
            <?= $msgError('fecha_pub') ?>
        </div>
        <div class="col-md-8 d-flex align-items-end">
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="contrato" name="contrato" value="1"
                       <?= (($datos['contrato'] ?? '') === '1') ? 'checked' : '' ?>>
                <label class="form-check-label" for="contrato">Disponible para la venta</label>
            </div>
        </div>
        <div class="col-12">
            <label class="form-label" for="notas">Descripción</label>
            <textarea class="form-control<?= $campoError('notas') ?>" id="notas" name="notas" rows="3"
                      maxlength="255"><?= e($datos['notas'] ?? '') ?></textarea>
            <?= $msgError('notas') ?>
            <div class="form-text">Máximo 255 caracteres.</div>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-pool"><i class="bi bi-check-lg"></i> <?= $modo === 'editar' ? 'Guardar cambios' : 'Crear piscina' ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>

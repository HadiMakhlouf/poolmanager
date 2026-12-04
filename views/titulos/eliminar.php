<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$titulo = $tituloModel->getById($id);
if ($titulo === null) {
    flash('warning', 'El producto que intentas eliminar no existe.');
    redirigir('index.php');
}

// Ejecución: solo cuando el usuario confirma (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) {
        flash('danger', 'La sesión expiró. Intenta eliminar de nuevo.');
    } else {
        try {
            $tituloModel->delete($id);
            flash('success', 'Producto eliminado correctamente.');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            flash('danger', 'No se pudo eliminar el producto porque tiene registros relacionados.');
        }
    }
    redirigir('index.php');
}

// Confirmación (GET)
$rutaBase = '../../';
$tituloPagina = 'Eliminar piscina';
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Eliminar piscina</h1>
        <p>Revisa los datos antes de confirmar.</p>
    </div>
</div>
<div class="panel" style="max-width:640px">
    <div class="alert alert-warning">Esta acción no se puede deshacer.</div>
    <dl class="detalle row">
        <dt class="col-sm-4">Código</dt><dd class="col-sm-8"><?= e($titulo['id_titulo']) ?></dd>
        <dt class="col-sm-4">Producto</dt><dd class="col-sm-8"><?= e($titulo['titulo']) ?></dd>
        <dt class="col-sm-4">Tipo</dt><dd class="col-sm-8"><?= e(Titulo::TIPOS[$titulo['tipo']] ?? $titulo['tipo']) ?></dd>
        <dt class="col-sm-4">Fabricante</dt><dd class="col-sm-8"><?= e($titulo['nombre_pub'] ?? 'Sin fabricante') ?></dd>
        <dt class="col-sm-4">Precio</dt><dd class="col-sm-8"><?= dinero($titulo['precio']) ?></dd>
    </dl>
    <form method="post" class="d-flex gap-2">
        <?= csrfCampo() ?>
        <button type="submit" class="btn btn-coral"><i class="bi bi-trash3"></i> Sí, eliminar producto</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </form>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

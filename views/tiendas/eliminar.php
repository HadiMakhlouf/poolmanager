<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$tienda = $tiendaModel->getById($id);
if ($tienda === null) {
    flash('warning', 'La tienda que intentas eliminar no existe.');
    redirigir('index.php');
}

// Ejecución: solo cuando el usuario confirma (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) {
        flash('danger', 'La sesión expiró. Intenta eliminar de nuevo.');
    } else {
        try {
            $tiendaModel->delete($id);
            flash('success', 'Tienda eliminada correctamente.');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            flash('danger', 'No se pudo eliminar la tienda porque tiene registros relacionados.');
        }
    }
    redirigir('index.php');
}

// Confirmación (GET)
$rutaBase = '../../';
$tituloPagina = 'Eliminar tienda';
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Eliminar tienda</h1>
        <p>Revisa los datos antes de confirmar.</p>
    </div>
</div>
<div class="panel" style="max-width:640px">
    <div class="alert alert-warning">Esta acción no se puede deshacer.</div>
    <dl class="detalle row">
        <dt class="col-sm-4">Código</dt><dd class="col-sm-8"><?= e($tienda['id_tienda']) ?></dd>
        <dt class="col-sm-4">Tienda</dt><dd class="col-sm-8"><?= e($tienda['nombre_tienda']) ?></dd>
        <dt class="col-sm-4">Dirección</dt><dd class="col-sm-8"><?= e($tienda['direcc_tienda']) ?>, <?= e($tienda['ciudad']) ?>, <?= e($tienda['estado']) ?> <?= e($tienda['pais']) ?></dd>
        <dt class="col-sm-4">Pago</dt><dd class="col-sm-8"><?= e($tienda['terminos']) ?></dd>
    </dl>
    <form method="post" class="d-flex gap-2">
        <?= csrfCampo() ?>
        <button type="submit" class="btn btn-coral"><i class="bi bi-trash3"></i> Sí, eliminar tienda</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </form>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

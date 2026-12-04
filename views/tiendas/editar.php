<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$tienda = $tiendaModel->getById($id);
if ($tienda === null) {
    flash('warning', 'La tienda que intentas editar no existe.');
    redirigir('index.php');
}

$campos = ['id_tienda', 'nombre_tienda', 'direcc_tienda', 'ciudad', 'estado', 'pais', 'cod_postal', 'terminos'];
$errores = [];
$datos = $tienda; // formulario precargado

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = datosPost($campos);
    $datos['id_tienda'] = $tienda['id_tienda']; // el código nunca cambia
    if (!csrfValido()) {
        $errores['_general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } else {
        $errores = $tiendaModel->validar($datos, false);
        if (empty($errores)) {
            try {
                $tiendaModel->update($id, $datos);
                flash('success', 'Tienda actualizada correctamente.');
                redirigir('index.php');
            } catch (PDOException $ex) {
                error_log($ex->getMessage());
                $errores['_general'] = 'No se pudo actualizar la tienda. Inténtalo de nuevo.';
            }
        }
    }
}

$modo = 'editar';
$rutaBase = '../../';
$tituloPagina = 'Editar tienda';
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Editar tienda</h1>
        <p><?= e($tienda['nombre_tienda']) ?> (código <?= e($tienda['id_tienda']) ?>)</p>
    </div>
</div>
<div class="panel"><?php require __DIR__ . '/_form.php'; ?></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

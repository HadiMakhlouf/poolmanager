<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$titulo = $tituloModel->getById($id);
if ($titulo === null) {
    flash('warning', 'El producto que intentas editar no existe.');
    redirigir('index.php');
}

$campos = ['id_titulo', 'titulo', 'tipo', 'id_pub', 'precio', 'avance', 'total_ventas', 'notas', 'fecha_pub', 'contrato'];
$errores = [];
$datos = $titulo; // formulario precargado
$datos['fecha_pub'] = substr((string)$titulo['fecha_pub'], 0, 10);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = datosPost($campos);
    $datos['id_titulo'] = $titulo['id_titulo']; // el código nunca cambia
    if (!csrfValido()) {
        $errores['_general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } else {
        $errores = $tituloModel->validar($datos, false);
        if (empty($errores)) {
            try {
                $tituloModel->update($id, $datos);
                flash('success', 'Producto actualizado correctamente.');
                redirigir('index.php');
            } catch (PDOException $ex) {
                error_log($ex->getMessage());
                $errores['_general'] = 'No se pudo actualizar el producto. Inténtalo de nuevo.';
            }
        }
    }
}

$modo = 'editar';
$rutaBase = '../../';
$tituloPagina = 'Editar piscina';
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Editar piscina</h1>
        <p><?= e($titulo['titulo']) ?> (código <?= e($titulo['id_titulo']) ?>)</p>
    </div>
</div>
<div class="panel"><?php require __DIR__ . '/_form.php'; ?></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$campos = ['id_tienda', 'nombre_tienda', 'direcc_tienda', 'ciudad', 'estado', 'pais', 'cod_postal', 'terminos'];
$errores = [];
$datos = ['terminos' => 'Net 30'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = datosPost($campos);
    if (!csrfValido()) {
        $errores['_general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } else {
        $errores = $tiendaModel->validar($datos, true);
        if (empty($errores)) {
            try {
                $tiendaModel->create($datos);
                flash('success', 'Tienda creada correctamente.');
                redirigir('index.php');
            } catch (PDOException $ex) {
                error_log($ex->getMessage());
                $errores['_general'] = 'No se pudo guardar la tienda. Inténtalo de nuevo.';
            }
        }
    }
}

$modo = 'crear';
$rutaBase = '../../';
$tituloPagina = 'Nueva tienda';
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Nueva tienda</h1>
        <p>Registra un nuevo punto de venta.</p>
    </div>
</div>
<div class="panel"><?php require __DIR__ . '/_form.php'; ?></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

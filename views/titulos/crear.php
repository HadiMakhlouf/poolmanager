<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores(); // para el <select> de fabricantes

$campos = ['id_titulo', 'titulo', 'tipo', 'id_pub', 'precio', 'avance', 'total_ventas', 'notas', 'fecha_pub', 'contrato'];
$errores = [];
$datos = ['avance' => '0', 'total_ventas' => '0', 'fecha_pub' => date('Y-m-d'), 'contrato' => '1'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = datosPost($campos);
    if (!csrfValido()) {
        $errores['_general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } else {
        $errores = $tituloModel->validar($datos, true);
        if (empty($errores)) {
            try {
                $tituloModel->create($datos);
                flash('success', 'Piscina agregada al catálogo.');
                redirigir('index.php');
            } catch (PDOException $ex) {
                error_log($ex->getMessage());
                $errores['_general'] = 'No se pudo guardar el producto. Inténtalo de nuevo.';
            }
        }
    }
}

$modo = 'crear';
$rutaBase = '../../';
$tituloPagina = 'Nueva piscina';
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Nueva piscina</h1>
        <p>Agrega un producto al catálogo.</p>
    </div>
</div>
<div class="panel"><?php require __DIR__ . '/_form.php'; ?></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

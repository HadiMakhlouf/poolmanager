<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$rutaBase = '../../';
$tituloPagina = 'Tiendas';
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Tiendas</h1>
        <p>Puntos de venta que distribuyen nuestras piscinas inflables.</p>
    </div>
    <a href="crear.php" class="btn btn-pool"><i class="bi bi-plus-lg"></i> Nueva tienda</a>
</div>

<div class="panel">
    <?php if (empty($tiendas)): ?>
        <div class="vacio">
            <i class="bi bi-shop"></i>
            <p class="mb-3">Todavía no hay tiendas registradas.</p>
            <a href="crear.php" class="btn btn-pool">Crear la primera tienda</a>
        </div>
    <?php else: ?>
        <div class="panel-head">
            <h2><?= count($tiendas) ?> tiendas registradas</h2>
            <input type="search" class="form-control" style="max-width:280px" placeholder="Buscar tienda o ciudad…"
                   aria-label="Buscar tienda" data-filtro="tabla-tiendas">
        </div>
        <div class="table-responsive">
            <table class="table table-pool table-hover align-middle" id="tabla-tiendas">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Tienda</th>
                        <th>Ubicación</th>
                        <th>Cód. postal</th>
                        <th>Pago</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($tiendas as $t): ?>
                    <tr data-fila>
                        <td><strong><?= e($t['id_tienda']) ?></strong></td>
                        <td><?= e($t['nombre_tienda']) ?><small><?= e($t['direcc_tienda']) ?></small></td>
                        <td><?= e($t['ciudad']) ?>, <?= e($t['estado']) ?><small><?= e($t['pais']) ?></small></td>
                        <td><?= e($t['cod_postal']) ?></td>
                        <td><span class="chip chip-float"><?= e($t['terminos']) ?></span></td>
                        <td>
                            <div class="acciones">
                                <a class="btn-icon" title="Editar" aria-label="Editar <?= e($t['nombre_tienda']) ?>"
                                   href="editar.php?id=<?= urlencode($t['id_tienda']) ?>"><i class="bi bi-pencil-square"></i></a>
                                <a class="btn-icon peligro" title="Eliminar" aria-label="Eliminar <?= e($t['nombre_tienda']) ?>"
                                   href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>"><i class="bi bi-trash3"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <p class="vacio" id="tabla-tiendas-vacio" hidden>Ninguna tienda coincide con tu búsqueda.</p>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

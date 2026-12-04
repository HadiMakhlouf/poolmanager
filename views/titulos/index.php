<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$rutaBase = '../../';
$tituloPagina = 'Títulos';
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Títulos</h1>
        <p>Catálogo de piscinas inflables y accesorios.</p>
    </div>
    <a href="crear.php" class="btn btn-pool"><i class="bi bi-plus-lg"></i> Nueva piscina</a>
</div>

<div class="panel">
    <?php if (empty($titulos)): ?>
        <div class="vacio">
            <i class="bi bi-water"></i>
            <p class="mb-3">El catálogo está vacío.</p>
            <a href="crear.php" class="btn btn-pool">Agregar la primera piscina</a>
        </div>
    <?php else: ?>
        <div class="panel-head">
            <h2><?= count($titulos) ?> productos en el catálogo</h2>
            <input type="search" class="form-control" style="max-width:280px" placeholder="Buscar producto o fabricante…"
                   aria-label="Buscar producto" data-filtro="tabla-titulos">
        </div>
        <div class="table-responsive">
            <table class="table table-pool table-hover align-middle" id="tabla-titulos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Tipo</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">Vendidas</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($titulos as $t): ?>
                    <tr data-fila>
                        <td><strong><?= e($t['id_titulo']) ?></strong></td>
                        <td><?= e($t['titulo']) ?><small><?= e($t['nombre_pub'] ?? 'Sin fabricante') ?></small></td>
                        <td><span class="chip chip-pool"><?= e(Titulo::TIPOS[$t['tipo']] ?? $t['tipo']) ?></span></td>
                        <td class="text-end"><?= dinero($t['precio']) ?></td>
                        <td class="text-end"><?= (int)$t['total_ventas'] ?></td>
                        <td>
                            <?php if ($t['contrato'] === '1'): ?>
                                <span class="chip chip-ok">Disponible</span>
                            <?php else: ?>
                                <span class="chip chip-coral">Agotada</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="acciones">
                                <a class="btn-icon" title="Editar" aria-label="Editar <?= e($t['titulo']) ?>"
                                   href="editar.php?id=<?= urlencode($t['id_titulo']) ?>"><i class="bi bi-pencil-square"></i></a>
                                <a class="btn-icon peligro" title="Eliminar" aria-label="Eliminar <?= e($t['titulo']) ?>"
                                   href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>"><i class="bi bi-trash3"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <p class="vacio" id="tabla-titulos-vacio" hidden>Ningún producto coincide con tu búsqueda.</p>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

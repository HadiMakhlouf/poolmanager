<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas = $tiendaModel->contar();
$resumen      = $tituloModel->getResumen();
$recientes    = $tituloModel->getRecientes(5);

$rutaBase = '';
$tituloPagina = 'Inicio';
$paginaActiva = 'inicio';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <img class="hero-ring" src="assets/img/logo.svg" alt="">
    <h1>Inflables listos para el verano</h1>
    <p>Controla tus tiendas y el catálogo de piscinas inflables desde un solo lugar.</p>
    <a href="views/titulos/crear.php" class="btn btn-float"><i class="bi bi-plus-lg"></i> Nueva piscina</a>
    <a href="views/tiendas/crear.php" class="btn btn-ghost-light ms-1"><i class="bi bi-shop"></i> Nueva tienda</a>
    <svg class="hero-waves" viewBox="0 0 1200 56" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 28 Q150 0 300 28 T600 28 T900 28 T1200 28 V56 H0Z" fill="rgba(238,249,251,.35)"/>
        <path d="M0 40 Q150 14 300 40 T600 40 T900 40 T1200 40 V56 H0Z" fill="#eef9fb"/>
    </svg>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat">
            <div class="stat-icon tone-pool"><i class="bi bi-shop"></i></div>
            <div><div class="stat-value"><?= $totalTiendas ?></div><div class="stat-label">Tiendas</div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat">
            <div class="stat-icon tone-float"><i class="bi bi-water"></i></div>
            <div><div class="stat-value"><?= (int)$resumen['productos'] ?></div><div class="stat-label">Productos en catálogo</div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat">
            <div class="stat-icon tone-lagoon"><i class="bi bi-check2-circle"></i></div>
            <div><div class="stat-value"><?= (int)$resumen['disponibles'] ?></div><div class="stat-label">Disponibles para la venta</div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat">
            <div class="stat-icon tone-coral"><i class="bi bi-bag-check"></i></div>
            <div><div class="stat-value"><?= number_format((int)$resumen['unidades']) ?></div><div class="stat-label">Unidades vendidas</div></div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h2>Últimos ingresos al catálogo</h2>
        <a href="views/titulos/index.php" class="btn btn-sm btn-outline-secondary">Ver todo el catálogo</a>
    </div>
    <?php if (empty($recientes)): ?>
        <div class="vacio"><i class="bi bi-water"></i>Aún no hay productos. Agrega la primera piscina.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-pool table-hover align-middle">
                <thead>
                    <tr><th>Producto</th><th>Tipo</th><th class="text-end">Precio</th><th>Ingreso</th></tr>
                </thead>
                <tbody>
                <?php foreach ($recientes as $r): ?>
                    <tr>
                        <td><?= e($r['titulo']) ?><small><?= e($r['nombre_pub'] ?? 'Sin fabricante') ?></small></td>
                        <td><span class="chip chip-pool"><?= e(Titulo::TIPOS[$r['tipo']] ?? $r['tipo']) ?></span></td>
                        <td class="text-end"><?= dinero($r['precio']) ?></td>
                        <td><?= e(date('d/m/Y', strtotime((string)$r['fecha_pub']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

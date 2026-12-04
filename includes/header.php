<?php
/**
 * Cabecera común + menú lateral del dashboard.
 * Variables que define cada página antes de incluirlo:
 *   $rutaBase     ruta relativa a la raíz del proyecto ('' o '../../')
 *   $tituloPagina texto de la barra superior y del <title>
 *   $paginaActiva 'inicio' | 'tiendas' | 'titulos'
 */
require_once __DIR__ . '/helpers.php';
$rutaBase     = $rutaBase ?? '';
$tituloPagina = $tituloPagina ?? 'PoolManager';
$paginaActiva = $paginaActiva ?? 'inicio';
$mensaje      = obtenerFlash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina) ?> | PoolManager</title>
    <link rel="icon" type="image/svg+xml" href="<?= $rutaBase ?>assets/img/logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fredoka:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= $rutaBase ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<aside class="sidebar" id="sidebar" aria-label="Menú principal">
    <a class="brand" href="<?= $rutaBase ?>index.php">
        <img src="<?= $rutaBase ?>assets/img/logo.svg" width="42" height="42" alt="">
        <span>PoolManager</span>
    </a>
    <nav class="side-nav">
        <a class="side-link<?= claseActiva($paginaActiva, 'inicio') ?>" href="<?= $rutaBase ?>index.php">
            <i class="bi bi-house-door"></i>
            <span>Inicio<small>Resumen del negocio</small></span>
        </a>
        <a class="side-link<?= claseActiva($paginaActiva, 'tiendas') ?>" href="<?= $rutaBase ?>views/tiendas/index.php">
            <i class="bi bi-shop"></i>
            <span>Tiendas<small>Puntos de venta</small></span>
        </a>
        <a class="side-link<?= claseActiva($paginaActiva, 'titulos') ?>" href="<?= $rutaBase ?>views/titulos/index.php">
            <i class="bi bi-water"></i>
            <span>Títulos<small>Catálogo de piscinas</small></span>
        </a>
    </nav>
    <svg class="side-waves" viewBox="0 0 260 90" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 40 Q32 18 65 40 T130 40 T195 40 T260 40 V90 H0Z" fill="rgba(20,184,207,.22)"/>
        <path d="M0 58 Q32 38 65 58 T130 58 T195 58 T260 58 V90 H0Z" fill="rgba(20,184,207,.35)"/>
    </svg>
</aside>
<div class="sidebar-backdrop" data-cerrar-menu></div>

<div class="main">
    <header class="topbar">
        <button class="btn btn-light menu-toggle" type="button" data-abrir-menu aria-label="Abrir menú">
            <i class="bi bi-list fs-4"></i>
        </button>
        <span class="topbar-title"><?= e($tituloPagina) ?></span>
        <span class="user-chip"><i class="bi bi-person-circle"></i> Administrador</span>
    </header>

    <main class="content">
        <?php if ($mensaje): ?>
            <div class="alert alert-<?= e($mensaje['tipo']) ?> alert-dismissible fade show" role="alert">
                <?= e($mensaje['mensaje']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

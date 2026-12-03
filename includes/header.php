<?php
require_once __DIR__ . '/../config/config.php';
$tituloPagina = $tituloPagina ?? 'BookManager';
$menuActivo   = $menuActivo   ?? 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina) ?> | BookManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= BASE_URL ?>/index.php" class="brand-link">
                <span class="brand-text fw-light"><i class="bi bi-book"></i> BookManager</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/index.php"
                           class="nav-link <?= $menuActivo === 'inicio' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Inicio</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/views/tiendas/index.php"
                           class="nav-link <?= $menuActivo === 'tiendas' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-shop"></i><p>Tiendas</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/views/titulos/index.php"
                           class="nav-link <?= $menuActivo === 'titulos' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-journal-bookmark"></i><p>Títulos</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0"><?= e($tituloPagina) ?></h3>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
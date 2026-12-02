<?php
/**
 * Encabezado común: estructura HTML, barra superior y menú lateral.
 * Variables opcionales: $tituloPagina y $paginaActiva.
 */

$config       = require __DIR__ . '/../config/config.php';
$baseUrl      = $config['base_url'];
$tituloPagina = $tituloPagina ?? 'Inicio';
$paginaActiva = $paginaActiva ?? '';

// Devuelve la clase del enlace según la sección activa
function claseMenu(string $seccion, string $activa): string
{
    return $seccion === $activa ? 'nav-link active' : 'nav-link';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?= htmlspecialchars($tituloPagina) ?> · BookManager</title>
    <link rel="icon" type="image/svg+xml" href="<?= $baseUrl ?>assets/img/favicon.svg?v=2">
    <link href="<?= $baseUrl ?>assets/css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <!-- Barra superior -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="<?= $baseUrl ?>index.php">
            <i class="fas fa-book-open me-2"></i>BookManager
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <div id="layoutSidenav">
        <!-- Menú lateral -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Principal</div>
                        <a class="<?= claseMenu('inicio', $paginaActiva) ?>" href="<?= $baseUrl ?>index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-house"></i></div>
                            Inicio
                        </a>

                        <div class="sb-sidenav-menu-heading">Gestión</div>
                        <a class="<?= claseMenu('tiendas', $paginaActiva) ?>" href="<?= $baseUrl ?>views/tiendas/index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                            Tiendas
                        </a>
                        <a class="<?= claseMenu('titulos', $paginaActiva) ?>" href="<?= $baseUrl ?>views/titulos/index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                            Títulos
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Base de datos:</div>
                    dblibreria
                </div>
            </nav>
        </div>

        <!-- Contenido principal -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
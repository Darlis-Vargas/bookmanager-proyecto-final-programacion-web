]<?php
/**
 * Página de inicio del sistema BookManager.
 */

require __DIR__ . '/config/database.php';
require __DIR__ . '/models/Tienda.php';
require __DIR__ . '/models/Titulo.php';

$db           = (new Database())->getConnection();
$totalTiendas = (new Tienda($db))->contar();
$totalTitulos = (new Titulo($db))->contar();

$tituloPagina = 'Inicio';
$paginaActiva = 'inicio';
require __DIR__ . '/includes/header.php';
?>
<h1 class="mt-4">Inicio</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Panel principal</li>
</ol>

<div class="row">
    <div class="col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50">Tiendas registradas</div>
                    <div class="fs-2 fw-bold"><?= $totalTiendas ?></div>
                </div>
                <i class="fas fa-store fa-2x text-white-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="<?= $baseUrl ?>views/tiendas/index.php">Ver tiendas</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50">Títulos registrados</div>
                    <div class="fs-2 fw-bold"><?= $totalTitulos ?></div>
                </div>
                <i class="fas fa-book fa-2x text-white-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="<?= $baseUrl ?>views/titulos/index.php">Ver títulos</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
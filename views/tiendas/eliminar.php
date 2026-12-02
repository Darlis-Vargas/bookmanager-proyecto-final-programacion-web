<?php
/**
 * Confirmación y eliminación de una tienda.
 */

require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda((new Database())->getConnection());
$id          = trim($_GET['id'] ?? '');
$tienda      = $tiendaModel->getById($id);

// Redirige al listado si la tienda no existe
if ($tienda === null) {
    header('Location: index.php?msg=no_existe');
    exit;
}

// Tablas relacionadas que impiden la eliminación
$referencias = $tiendaModel->getReferencias($id);

// Procesa la confirmación de eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($referencias)) {
        $tiendaModel->delete($id);
        header('Location: index.php?msg=eliminada');
    } else {
        header('Location: index.php?msg=con_referencias');
    }
    exit;
}

$tituloPagina = 'Eliminar tienda';
$paginaActiva = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Eliminar tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $baseUrl ?>index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Eliminar</li>
</ol>

<div class="card card-bm mb-4">
    <div class="card-header"><i class="fas fa-trash me-1"></i>Confirmar eliminación</div>
    <div class="card-body">
        <dl class="row mb-4">
            <dt class="col-sm-3">Código</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($tienda['id_tienda']) ?></dd>

            <dt class="col-sm-3">Nombre</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($tienda['nombre_tienda']) ?></dd>

            <dt class="col-sm-3">Dirección</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($tienda['direcc_tienda']) ?></dd>

            <dt class="col-sm-3">Ubicación</dt>
            <dd class="col-sm-9">
                <?= htmlspecialchars($tienda['ciudad']) ?>, <?= htmlspecialchars($tienda['estado']) ?>
                (<?= htmlspecialchars($tienda['pais']) ?>)
            </dd>
        </dl>

        <?php if ($referencias): ?>
            <div class="alert alert-warning alert-bm">
                <i class="fas fa-lock me-1"></i>
                <strong>No es posible eliminar esta tienda.</strong>
                Tiene registros relacionados en: <?= htmlspecialchars(implode(', ', $referencias)) ?>.
            </div>
            <a href="index.php" class="btn btn-secondary">Volver al listado</a>
        <?php else: ?>
            <div class="alert alert-danger alert-bm">
                <i class="fas fa-triangle-exclamation me-1"></i>
                ¿Está seguro de que desea eliminar esta tienda? Esta acción no se puede deshacer.
            </div>
            <form method="post" class="d-inline">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash me-1"></i>Sí, eliminar
                </button>
            </form>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
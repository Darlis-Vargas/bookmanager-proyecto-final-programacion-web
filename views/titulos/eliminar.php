<?php
/**
 * Confirmación y eliminación de un título.
 */

require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo((new Database())->getConnection());
$id          = trim($_GET['id'] ?? '');
$titulo      = $tituloModel->getById($id);

// Redirige al listado si el título no existe
if ($titulo === null) {
    header('Location: index.php?msg=no_existe');
    exit;
}

// Tablas relacionadas que impiden la eliminación
$referencias = $tituloModel->getReferencias($id);

// Procesa la confirmación de eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($referencias)) {
        $tituloModel->delete($id);
        header('Location: index.php?msg=eliminado');
    } else {
        header('Location: index.php?msg=con_referencias');
    }
    exit;
}

// Nombre del publicador a partir de su código
$nombresPub = array_column($tituloModel->getPublicadores(), 'nombre_pub', 'id_pub');
$publicador = $nombresPub[$titulo['id_pub']] ?? 'Sin publicador';

$tituloPagina = 'Eliminar título';
$paginaActiva = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Eliminar título</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $baseUrl ?>index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
    <li class="breadcrumb-item active">Eliminar</li>
</ol>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-trash me-1"></i>Confirmar eliminación</div>
    <div class="card-body">
        <dl class="row mb-4">
            <dt class="col-sm-3">Código</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($titulo['id_titulo']) ?></dd>

            <dt class="col-sm-3">Título</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($titulo['titulo']) ?></dd>

            <dt class="col-sm-3">Publicador</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($publicador) ?></dd>

            <dt class="col-sm-3">Precio</dt>
            <dd class="col-sm-9">
                <?= $titulo['precio'] !== null ? '$' . number_format((float) $titulo['precio'], 2) : '—' ?>
            </dd>

            <dt class="col-sm-3">Publicación</dt>
            <dd class="col-sm-9"><?= date('d/m/Y', strtotime($titulo['fecha_pub'])) ?></dd>
        </dl>

        <?php if ($referencias): ?>
            <div class="alert alert-warning">
                <i class="fas fa-lock me-1"></i>
                <strong>No es posible eliminar este título.</strong>
                Tiene registros relacionados en: <?= htmlspecialchars(implode(', ', $referencias)) ?>.
            </div>
            <a href="index.php" class="btn btn-secondary">Volver al listado</a>
        <?php else: ?>
            <div class="alert alert-danger">
                <i class="fas fa-triangle-exclamation me-1"></i>
                ¿Está seguro de que desea eliminar este título? Esta acción no se puede deshacer.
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
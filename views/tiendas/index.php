<?php
/**
 * Listado de tiendas.
 */

require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda((new Database())->getConnection());
$busqueda    = trim($_GET['q'] ?? '');
$tiendas     = $tiendaModel->getAll($busqueda);

// Mensajes de resultado de las operaciones
$mensajes = [
    'creada'          => ['success', 'La tienda se registró correctamente.'],
    'actualizada'     => ['success', 'La tienda se actualizó correctamente.'],
    'eliminada'       => ['success', 'La tienda se eliminó correctamente.'],
    'no_existe'       => ['warning', 'La tienda solicitada no existe.'],
    'con_referencias' => ['danger', 'No se puede eliminar la tienda porque tiene registros relacionados.'],
];
$mensaje = $mensajes[$_GET['msg'] ?? ''] ?? null;

$tituloPagina = 'Tiendas';
$paginaActiva = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Tiendas</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $baseUrl ?>index.php">Inicio</a></li>
    <li class="breadcrumb-item active">Tiendas</li>
</ol>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $mensaje[0] ?> alert-dismissible fade show" role="alert">
        <?= $mensaje[1] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-store me-1"></i>Listado de tiendas (<?= count($tiendas) ?>)</span>
        <a href="crear.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Nueva tienda
        </a>
    </div>
    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="search" class="form-control" name="q"
                           placeholder="Buscar por código, nombre o ciudad"
                           value="<?= htmlspecialchars($busqueda) ?>">
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Buscar</button>
                <?php if ($busqueda !== ''): ?>
                    <a href="index.php" class="btn btn-outline-secondary">Limpiar</a>
                <?php endif; ?>
            </div>
        </form>

        <?php if (empty($tiendas)): ?>
            <p class="text-muted mb-0">
                <?= $busqueda !== ''
                    ? 'No se encontraron tiendas que coincidan con "' . htmlspecialchars($busqueda) . '".'
                    : 'No hay tiendas registradas.' ?>
            </p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Ciudad</th>
                            <th>Estado</th>
                            <th>País</th>
                            <th>C. postal</th>
                            <th>Términos</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tiendas as $t): ?>
                            <tr>
                                <td><?= htmlspecialchars($t['id_tienda']) ?></td>
                                <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                                <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                                <td><?= htmlspecialchars($t['ciudad']) ?></td>
                                <td><?= htmlspecialchars($t['estado']) ?></td>
                                <td><?= htmlspecialchars($t['pais']) ?></td>
                                <td><?= htmlspecialchars($t['cod_postal']) ?></td>
                                <td><?= htmlspecialchars($t['terminos']) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>"
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>"
                                       class="btn btn-danger btn-sm" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
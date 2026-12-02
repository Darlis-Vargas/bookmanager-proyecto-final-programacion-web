<?php
/**
 * Listado de títulos.
 */

require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo((new Database())->getConnection());
$busqueda    = trim($_GET['q'] ?? '');
$titulos     = $tituloModel->getAll($busqueda);

// Mensajes de resultado de las operaciones
$mensajes = [
    'creado'          => ['success', 'El título se registró correctamente.'],
    'actualizado'     => ['success', 'El título se actualizó correctamente.'],
    'eliminado'       => ['success', 'El título se eliminó correctamente.'],
    'no_existe'       => ['warning', 'El título solicitado no existe.'],
    'con_referencias' => ['danger', 'No se puede eliminar el título porque tiene registros relacionados.'],
];
$mensaje = $mensajes[$_GET['msg'] ?? ''] ?? null;

$tituloPagina = 'Títulos';
$paginaActiva = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Títulos</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $baseUrl ?>index.php">Inicio</a></li>
    <li class="breadcrumb-item active">Títulos</li>
</ol>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $mensaje[0] ?> alert-dismissible fade show" role="alert">
        <?= $mensaje[1] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-book me-1"></i>Listado de títulos (<?= count($titulos) ?>)</span>
        <a href="crear.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Nuevo título
        </a>
    </div>
    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="search" class="form-control" name="q"
                           placeholder="Buscar por código, título, tipo o publicador"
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

        <?php if (empty($titulos)): ?>
            <p class="text-muted mb-0">
                <?= $busqueda !== ''
                    ? 'No se encontraron títulos que coincidan con "' . htmlspecialchars($busqueda) . '".'
                    : 'No hay títulos registrados.' ?>
            </p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Código</th>
                            <th>Título</th>
                            <th>Publicador</th>
                            <th class="text-end">Precio</th>
                            <th>Publicación</th>
                            <th class="text-center">Contrato</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($titulos as $t): ?>
                            <tr>
                                <td><?= htmlspecialchars($t['id_titulo']) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($t['titulo']) ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($t['tipo']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($t['nombre_pub'] ?? 'Sin publicador') ?></td>
                                <td class="text-end text-nowrap">
                                    <?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '—' ?>
                                </td>
                                <td class="text-nowrap"><?= date('d/m/Y', strtotime($t['fecha_pub'])) ?></td>
                                <td class="text-center">
                                    <?php if ($t['contrato'] === '1'): ?>
                                        <span class="badge bg-success">Sí</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">No</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>"
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>"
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
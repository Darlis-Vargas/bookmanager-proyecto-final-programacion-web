<?php
/**
 * Formulario de edición de una tienda existente.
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

$errores = [];
$datos   = $tienda;

// Procesa el formulario enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos              = $tiendaModel->limpiarDatos($_POST);
    $datos['id_tienda'] = $id;
    $errores            = $tiendaModel->validar($datos, false);

    if (empty($errores)) {
        $tiendaModel->update($id, $datos);
        header('Location: index.php?msg=actualizada');
        exit;
    }
}

$tituloPagina = 'Editar tienda';
$paginaActiva = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Editar tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $baseUrl ?>index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Editar</li>
</ol>

<?php if ($errores): ?>
    <div class="alert alert-danger alert-bm">
        <strong>Revise los siguientes datos:</strong>
        <ul class="mb-0">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card card-bm mb-4">
    <div class="card-header"><i class="fas fa-pen me-1"></i>Datos de la tienda</div>
    <div class="card-body">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="id_tienda" class="form-label">Código</label>
                    <input type="text" class="form-control" id="id_tienda"
                           value="<?= htmlspecialchars($id) ?>" readonly>
                </div>
                <div class="col-md-9">
                    <label for="nombre_tienda" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda"
                           maxlength="40" required value="<?= htmlspecialchars($datos['nombre_tienda']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="direcc_tienda" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direcc_tienda" name="direcc_tienda"
                           maxlength="40" required value="<?= htmlspecialchars($datos['direcc_tienda']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad"
                           maxlength="15" required value="<?= htmlspecialchars($datos['ciudad']) ?>">
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado</label>
                    <input type="text" class="form-control" id="estado" name="estado"
                           maxlength="2" required value="<?= htmlspecialchars($datos['estado']) ?>">
                </div>
                <div class="col-md-3">
                    <label for="pais" class="form-label">País</label>
                    <input type="text" class="form-control" id="pais" name="pais"
                           maxlength="3" required value="<?= htmlspecialchars($datos['pais']) ?>">
                </div>
                <div class="col-md-3">
                    <label for="cod_postal" class="form-label">Código postal</label>
                    <input type="text" class="form-control" id="cod_postal" name="cod_postal"
                           maxlength="5" required value="<?= htmlspecialchars($datos['cod_postal']) ?>">
                </div>
                <div class="col-md-3">
                    <label for="terminos" class="form-label">Términos</label>
                    <input type="text" class="form-control" id="terminos" name="terminos"
                           maxlength="6" required value="<?= htmlspecialchars($datos['terminos']) ?>">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Guardar cambios
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
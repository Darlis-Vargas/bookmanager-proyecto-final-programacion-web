<?php
/**
 * Formulario de edición de un título existente.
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

$publicadores = $tituloModel->getPublicadores();
$errores      = [];

// Carga los datos actuales con la fecha en formato AAAA-MM-DD
$datos              = $tituloModel->limpiarDatos($titulo);
$datos['fecha_pub'] = substr($datos['fecha_pub'], 0, 10);

// Procesa el formulario enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos              = $tituloModel->limpiarDatos($_POST);
    $datos['id_titulo'] = $id;
    $errores            = $tituloModel->validar($datos, false);

    if (empty($errores)) {
        $tituloModel->update($id, $datos);
        header('Location: index.php?msg=actualizado');
        exit;
    }
}

$tituloPagina = 'Editar título';
$paginaActiva = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Editar título</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $baseUrl ?>index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
    <li class="breadcrumb-item active">Editar</li>
</ol>

<?php if ($errores): ?>
    <div class="alert alert-danger">
        <strong>Revise los siguientes datos:</strong>
        <ul class="mb-0">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-pen me-1"></i>Datos del título</div>
    <div class="card-body">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="id_titulo" class="form-label">Código</label>
                    <input type="text" class="form-control" id="id_titulo"
                           value="<?= htmlspecialchars($id) ?>" readonly>
                </div>
                <div class="col-md-9">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="titulo" name="titulo"
                           maxlength="60" required value="<?= htmlspecialchars($datos['titulo']) ?>">
                </div>

                <div class="col-md-4">
                    <label for="tipo" class="form-label">Tipo</label>
                    <input type="text" class="form-control" id="tipo" name="tipo"
                           maxlength="15" required value="<?= htmlspecialchars($datos['tipo']) ?>">
                </div>
                <div class="col-md-8">
                    <label for="id_pub" class="form-label">Publicador</label>
                    <select class="form-select" id="id_pub" name="id_pub" required>
                        <option value="">Seleccione un publicador</option>
                        <?php foreach ($publicadores as $p): ?>
                            <option value="<?= htmlspecialchars($p['id_pub']) ?>"
                                <?= $datos['id_pub'] === $p['id_pub'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nombre_pub']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="number" class="form-control" id="precio" name="precio"
                           step="0.01" value="<?= htmlspecialchars($datos['precio']) ?>">
                </div>
                <div class="col-md-4">
                    <label for="avance" class="form-label">Avance</label>
                    <input type="number" class="form-control" id="avance" name="avance"
                           step="0.01" value="<?= htmlspecialchars($datos['avance']) ?>">
                </div>
                <div class="col-md-4">
                    <label for="total_ventas" class="form-label">Total de ventas</label>
                    <input type="number" class="form-control" id="total_ventas" name="total_ventas"
                           step="1" value="<?= htmlspecialchars($datos['total_ventas']) ?>">
                </div>

                <div class="col-md-6">
                    <label for="fecha_pub" class="form-label">Fecha de publicación</label>
                    <input type="date" class="form-control" id="fecha_pub" name="fecha_pub"
                           required value="<?= htmlspecialchars($datos['fecha_pub']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="contrato" class="form-label">Contrato</label>
                    <select class="form-select" id="contrato" name="contrato" required>
                        <option value="">Seleccione una opción</option>
                        <option value="1" <?= $datos['contrato'] === '1' ? 'selected' : '' ?>>Sí</option>
                        <option value="0" <?= $datos['contrato'] === '0' ? 'selected' : '' ?>>No</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="notas" class="form-label">Notas</label>
                    <textarea class="form-control" id="notas" name="notas" rows="3"
                              maxlength="255"><?= htmlspecialchars($datos['notas']) ?></textarea>
                </div>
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
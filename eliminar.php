<?php
/**
 * DELETE: GET muestra la confirmación; POST (con token CSRF) elimina el contacto.
 */
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/fotos.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirPostConCsrf();
    $c = buscarContactoOFallar($pdo, $_POST['id'] ?? null);

    $stmt = $pdo->prepare('DELETE FROM contactos WHERE id = ?');
    $stmt->execute([$c['id']]);
    borrarFoto($c['foto']);

    flash('Se eliminó a ' . $c['nombre'] . ' ' . $c['apellido'] . ' de la agenda.');
    redirigir('index.php');
}

// GET: confirmación previa antes de eliminar.
$c = buscarContactoOFallar($pdo, $_GET['id'] ?? null);

$titulo = 'Eliminar contacto';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-danger shadow-sm">
            <div class="card-body p-4 text-center">
                <i class="bi bi-exclamation-triangle text-danger display-5"></i>
                <h1 class="h4 mt-2">¿Eliminar este contacto?</h1>
                <img src="<?= e($c['foto']) ?>" alt="Foto de <?= e($c['nombre']) ?>" class="avatar avatar-lg my-3">
                <p class="fs-5 mb-1"><strong><?= e($c['nombre'] . ' ' . $c['apellido']) ?></strong></p>
                <p class="text-secondary"><?= e($c['telefono']) ?></p>
                <p class="text-danger small">Esta acción no se puede deshacer.</p>
                <form method="post" action="eliminar.php" class="d-flex gap-2 justify-content-center">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <a href="ver.php?id=<?= (int) $c['id'] ?>" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

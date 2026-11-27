<?php
/**
 * READ: listado de contactos con búsqueda por nombre, apellido, teléfono o correo.
 */
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/funciones.php';

$busqueda = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 100);

if ($busqueda !== '') {
    // El texto buscado se envía como parámetro: nunca se concatena en el SQL.
    $patron = '%' . $busqueda . '%';
    $stmt = $pdo->prepare(
        'SELECT id, nombre, apellido, telefono, email, foto FROM contactos
         WHERE nombre LIKE ? OR apellido LIKE ? OR telefono LIKE ? OR email LIKE ?
         ORDER BY nombre, apellido'
    );
    $stmt->execute([$patron, $patron, $patron, $patron]);
} else {
    $stmt = $pdo->prepare('SELECT id, nombre, apellido, telefono, email, foto FROM contactos ORDER BY nombre, apellido');
    $stmt->execute();
}
$contactos = $stmt->fetchAll();

$titulo = 'Contactos';
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <h1 class="h3 mb-0"><i class="bi bi-people"></i> Mis contactos</h1>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-person-plus"></i> Nuevo contacto</a>
</div>

<form class="mb-4" method="get" action="index.php" role="search">
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" name="q" class="form-control" maxlength="100" value="<?= e($busqueda) ?>"
               placeholder="Buscar por nombre, apellido, teléfono o correo">
        <button class="btn btn-primary" type="submit">Buscar</button>
        <?php if ($busqueda !== ''): ?>
            <a class="btn btn-outline-secondary" href="index.php">Limpiar</a>
        <?php endif; ?>
    </div>
</form>

<?php if ($busqueda !== ''): ?>
    <p class="text-secondary">
        <?= count($contactos) ?> resultado(s) para «<strong><?= e($busqueda) ?></strong>»
    </p>
<?php endif; ?>

<?php if (!$contactos): ?>
    <div class="text-center text-secondary py-5">
        <i class="bi bi-person-x display-5"></i>
        <p class="mt-2"><?= $busqueda !== '' ? 'No hay contactos que coincidan con la búsqueda.' : 'Aún no hay contactos registrados.' ?></p>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($contactos as $c): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="card contacto h-100 border-0 shadow-sm">
                    <div class="card-body d-flex gap-3">
                        <img src="<?= e($c['foto']) ?>" alt="Foto de <?= e($c['nombre']) ?>" class="avatar">
                        <div class="min-w-0">
                            <h2 class="h6 mb-1 text-truncate"><?= e($c['nombre'] . ' ' . $c['apellido']) ?></h2>
                            <div class="small text-secondary"><i class="bi bi-telephone"></i> <?= e($c['telefono']) ?></div>
                            <?php if ($c['email']): ?>
                                <div class="small text-secondary text-truncate"><i class="bi bi-envelope"></i> <?= e($c['email']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 d-flex justify-content-end gap-2 pt-0">
                        <a href="ver.php?id=<?= (int) $c['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> Ver</a>
                        <a href="editar.php?id=<?= (int) $c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Editar</a>
                        <a href="eliminar.php?id=<?= (int) $c['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Eliminar</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

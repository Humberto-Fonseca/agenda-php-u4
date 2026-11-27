<?php
/**
 * READ individual: detalle de un contacto.
 */
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/funciones.php';

$c = buscarContactoOFallar($pdo, $_GET['id'] ?? null);

$titulo = $c['nombre'] . ' ' . $c['apellido'];
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center gap-4 mb-4">
                    <img src="<?= e($c['foto']) ?>" alt="Foto de <?= e($c['nombre']) ?>" class="avatar avatar-lg">
                    <div>
                        <h1 class="h3 mb-1"><?= e($c['nombre'] . ' ' . $c['apellido']) ?></h1>
                        <span class="badge text-bg-light">Contacto #<?= (int) $c['id'] ?></span>
                    </div>
                </div>
                <dl class="row detalle mb-0">
                    <dt class="col-sm-3"><i class="bi bi-telephone"></i> Teléfono</dt>
                    <dd class="col-sm-9"><?= e($c['telefono']) ?></dd>
                    <dt class="col-sm-3"><i class="bi bi-envelope"></i> Correo</dt>
                    <dd class="col-sm-9"><?= $c['email'] ? e($c['email']) : '<span class="text-secondary">—</span>' ?></dd>
                    <dt class="col-sm-3"><i class="bi bi-geo-alt"></i> Dirección</dt>
                    <dd class="col-sm-9"><?= $c['direccion'] ? e($c['direccion']) : '<span class="text-secondary">—</span>' ?></dd>
                    <dt class="col-sm-3"><i class="bi bi-journal-text"></i> Notas</dt>
                    <dd class="col-sm-9"><?= $c['notas'] ? nl2br(e($c['notas'])) : '<span class="text-secondary">—</span>' ?></dd>
                    <dt class="col-sm-3"><i class="bi bi-calendar"></i> Registrado</dt>
                    <dd class="col-sm-9"><?= e(date('d/m/Y H:i', strtotime($c['fecha_creacion']))) ?></dd>
                </dl>
            </div>
            <div class="card-footer bg-transparent d-flex justify-content-between">
                <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
                <div class="d-flex gap-2">
                    <a href="editar.php?id=<?= (int) $c['id'] ?>" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
                    <a href="eliminar.php?id=<?= (int) $c['id'] ?>" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Eliminar</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

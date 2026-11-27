<?php
/**
 * Formulario de contacto compartido por crear.php y editar.php.
 * Variables esperadas: $accion, $valores, $errores, $contacto (null al crear), $textoBoton.
 */
$v = fn(string $campo) => e($valores[$campo] ?? '');
$clase = fn(string $campo) => isset($errores[$campo]) ? 'form-control is-invalid' : 'form-control';
$error = fn(string $campo) => isset($errores[$campo])
    ? '<div class="invalid-feedback">' . e($errores[$campo]) . '</div>' : '';
?>
<?php if ($errores): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle"></i> Revise los campos marcados: el servidor encontró <?= count($errores) ?> error(es).
    </div>
<?php endif; ?>

<form action="<?= e($accion) ?>" method="post" enctype="multipart/form-data" class="row g-3">
    <?= campoCsrf() ?>
    <?php if ($contacto): ?>
        <input type="hidden" name="id" value="<?= (int) $contacto['id'] ?>">
    <?php endif; ?>

    <div class="col-md-6">
        <label class="form-label" for="nombre">Nombre *</label>
        <input class="<?= $clase('nombre') ?>" id="nombre" name="nombre" type="text" required maxlength="100"
               value="<?= $v('nombre') ?>">
        <?= $error('nombre') ?>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="apellido">Apellido *</label>
        <input class="<?= $clase('apellido') ?>" id="apellido" name="apellido" type="text" required maxlength="100"
               value="<?= $v('apellido') ?>">
        <?= $error('apellido') ?>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="telefono">Teléfono *</label>
        <input class="<?= $clase('telefono') ?>" id="telefono" name="telefono" type="tel" required maxlength="20"
               pattern="\+?[0-9\s()\-]{7,20}" title="De 7 a 20 dígitos; puede incluir +, espacios, guiones o paréntesis"
               placeholder="961 123 4567" value="<?= $v('telefono') ?>">
        <?= $error('telefono') ?>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="email">Correo electrónico</label>
        <input class="<?= $clase('email') ?>" id="email" name="email" type="email" maxlength="120"
               placeholder="nombre@ejemplo.com" value="<?= $v('email') ?>">
        <?= $error('email') ?>
    </div>
    <div class="col-12">
        <label class="form-label" for="direccion">Dirección</label>
        <input class="<?= $clase('direccion') ?>" id="direccion" name="direccion" type="text" maxlength="255"
               value="<?= $v('direccion') ?>">
        <?= $error('direccion') ?>
    </div>
    <div class="col-12">
        <label class="form-label" for="notas">Notas</label>
        <textarea class="<?= $clase('notas') ?>" id="notas" name="notas" rows="3" maxlength="2000"><?= $v('notas') ?></textarea>
        <?= $error('notas') ?>
    </div>
    <div class="col-12">
        <label class="form-label" for="foto"><?= $contacto ? 'Foto (déjela vacía para conservar la actual)' : 'Foto *' ?></label>
        <div class="d-flex align-items-center gap-3">
            <?php if ($contacto): ?>
                <img src="<?= e($contacto['foto']) ?>" alt="Foto actual" class="avatar">
            <?php endif; ?>
            <div class="flex-grow-1">
                <input class="<?= $clase('foto') ?>" id="foto" name="foto" type="file"
                       accept="image/jpeg,image/png,image/webp" <?= $contacto ? '' : 'required' ?>>
                <div class="form-text">JPG, PNG o WEBP · máximo 2 MB</div>
                <?= $error('foto') ?>
            </div>
        </div>
    </div>
    <div class="col-12 d-flex gap-2 justify-content-end">
        <a href="<?= $contacto ? 'ver.php?id=' . (int) $contacto['id'] : 'index.php' ?>" class="btn btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= e($textoBoton) ?></button>
    </div>
</form>

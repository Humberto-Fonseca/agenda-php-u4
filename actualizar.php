<?php
/**
 * UPDATE (lógica): valida los cambios y ejecuta el UPDATE.
 */
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/fotos.php';

exigirPostConCsrf();

// El contacto debe existir antes de modificarlo.
$anterior = buscarContactoOFallar($pdo, $_POST['id'] ?? null);
$id = (int) $anterior['id'];

[$datos, $errores] = validarContacto($_POST);

// La foto es opcional al editar: si no se envía, se conserva la actual.
$fotoNueva = null;
if (!$errores) {
    [$fotoNueva, $errorFoto] = subirFoto(false);
    if ($errorFoto) {
        $errores['foto'] = $errorFoto;
    }
}

if ($errores) {
    guardarFormulario($datos, $errores);
    redirigir('editar.php?id=' . $id);
}

$stmt = $pdo->prepare(
    'UPDATE contactos
     SET nombre = ?, apellido = ?, telefono = ?, foto = ?, email = ?, direccion = ?, notas = ?
     WHERE id = ?'
);
$stmt->execute([
    $datos['nombre'], $datos['apellido'], $datos['telefono'], $fotoNueva ?? $anterior['foto'],
    $datos['email'], $datos['direccion'], $datos['notas'], $id,
]);

// Si se reemplazó la foto, se elimina el archivo anterior.
if ($fotoNueva) {
    borrarFoto($anterior['foto']);
}

flash('Contacto actualizado correctamente.');
redirigir('ver.php?id=' . $id);

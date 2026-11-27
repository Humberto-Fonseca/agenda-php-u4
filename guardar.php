<?php
/**
 * CREATE (lógica): valida los datos del formulario y ejecuta el INSERT.
 */
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/fotos.php';

exigirPostConCsrf();

// 1. Validación en el servidor (no se confía en la validación HTML5 del navegador).
[$datos, $errores] = validarContacto($_POST);

// 2. La foto es obligatoria; solo se sube si los demás datos son válidos.
if (!$errores) {
    [$foto, $errorFoto] = subirFoto(true);
    if ($errorFoto) {
        $errores['foto'] = $errorFoto;
    }
} else {
    $errores['foto'] = 'Vuelva a seleccionar la foto.';
}

if ($errores) {
    guardarFormulario($datos, $errores);
    redirigir('crear.php');
}

// 3. INSERT con sentencia preparada: los valores viajan separados del SQL.
$stmt = $pdo->prepare(
    'INSERT INTO contactos (nombre, apellido, telefono, foto, email, direccion, notas)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $datos['nombre'], $datos['apellido'], $datos['telefono'], $foto,
    $datos['email'], $datos['direccion'], $datos['notas'],
]);

flash('Contacto guardado correctamente.');
redirigir('ver.php?id=' . $pdo->lastInsertId());

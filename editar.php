<?php
/**
 * UPDATE (vista): formulario con los datos actuales del contacto. Lo procesa actualizar.php.
 */
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/funciones.php';

$contacto = buscarContactoOFallar($pdo, $_GET['id'] ?? null);

// Si actualizar.php encontró errores, se muestran los datos que el usuario escribió.
[$anteriores, $errores] = recuperarFormulario();
$valores = $anteriores ?: $contacto;
$accion = 'actualizar.php';
$textoBoton = 'Guardar cambios';

$titulo = 'Editar contacto';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4"><i class="bi bi-pencil-square"></i> Editar contacto</h1>
                <?php require __DIR__ . '/includes/formulario.php'; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

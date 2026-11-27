<?php
/**
 * CREATE (vista): formulario para registrar un contacto. Lo procesa guardar.php.
 */
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/funciones.php';

// Si guardar.php encontró errores, se recuperan los datos escritos y los mensajes.
[$valores, $errores] = recuperarFormulario();
$accion = 'guardar.php';
$contacto = null;
$textoBoton = 'Guardar contacto';

$titulo = 'Nuevo contacto';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4"><i class="bi bi-person-plus"></i> Nuevo contacto</h1>
                <?php require __DIR__ . '/includes/formulario.php'; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

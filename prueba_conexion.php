<?php
/**
 * Verificación de la conexión PDO: muestra el estado de la conexión a MySQL
 * usando el mismo config/db.php que el resto del sistema.
 */
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/funciones.php';

// Consultas de verificación con sentencias preparadas.
$stmt = $pdo->prepare('SELECT DATABASE() AS base, VERSION() AS version, NOW() AS hora');
$stmt->execute();
$info = $stmt->fetch();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM contactos');
$stmt->execute();
$total = (int) $stmt->fetchColumn();

$titulo = 'Prueba de conexión';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-success shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 text-success"><i class="bi bi-database-check"></i> Conexión PDO establecida</h1>
                <p class="text-secondary">config/db.php creó el objeto PDO y MySQL respondió a las consultas.</p>
                <table class="table mb-0">
                    <tr><th>Driver PDO</th><td><?= e($pdo->getAttribute(PDO::ATTR_DRIVER_NAME)) ?></td></tr>
                    <tr><th>Modo de errores</th><td><?= $pdo->getAttribute(PDO::ATTR_ERRMODE) === PDO::ERRMODE_EXCEPTION ? 'PDO::ERRMODE_EXCEPTION' : 'otro' ?></td></tr>
                    <tr><th>Base de datos</th><td><?= e($info['base']) ?></td></tr>
                    <tr><th>Versión del servidor</th><td><?= e($info['version']) ?></td></tr>
                    <tr><th>Hora del servidor MySQL</th><td><?= e($info['hora']) ?></td></tr>
                    <tr><th>Contactos registrados</th><td><?= $total ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

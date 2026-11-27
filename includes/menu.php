<?php
// Menú común en todas las páginas. Marca como activa la página actual.
$paginaActual = basename($_SERVER['SCRIPT_NAME']);
$enlaces = [
    'index.php' => ['bi-people', 'Contactos'],
    'crear.php' => ['bi-person-plus', 'Nuevo contacto'],
];
?>
<nav class="navbar navbar-expand-md navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php"><i class="bi bi-journal-bookmark-fill"></i> Agenda</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <?php foreach ($enlaces as $archivo => [$icono, $texto]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $paginaActual === $archivo ? 'active' : '' ?>" href="<?= $archivo ?>">
                            <i class="bi <?= $icono ?>"></i> <?= $texto ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <form class="d-flex" role="search" action="index.php" method="get">
                <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Buscar contacto"
                       maxlength="100" value="<?= e($_GET['q'] ?? '') ?>" aria-label="Buscar">
                <button class="btn btn-light btn-sm" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>
</nav>

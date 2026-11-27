<?php
// Encabezado común: se incluye al inicio de cada página. Usa $titulo si está definido.
$titulo = $titulo ?? 'Agenda de contactos';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · Agenda de contactos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<?php require __DIR__ . '/menu.php'; ?>
<main class="container py-4 flex-grow-1">
<?php mostrarFlash(); ?>

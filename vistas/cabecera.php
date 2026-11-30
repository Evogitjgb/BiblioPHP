<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>Biblioteca - <?= e($tituloPagina) ?></title>
</head>
<body>
    <nav>
        <a href="index.php">Libros</a>
        <a href="socios.php">Socios</a>
        <a href="prestamos.php">Préstamos</a>
    </nav>
    <main>
        <h1><?=  e($tituloPagina) ?></h1>
        <?php if ($mensaje !== ''): ?>
            <p class="ok"><?=  e($mensaje) ?></p>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <p class="error"><?=  e($error) ?></p>
        <?php endif; ?>
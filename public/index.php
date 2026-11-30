<?php
    require_once __DIR__ . "/../bootstrap.php";

    $tituloPagina = "Libros";
    $mensaje = "";
    $error = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if ($_POST['accion'] === 'alta') {
                $libro = new Libro($_POST['titulo'] ?? '',$_POST['autor'] ?? '', (int)($_POST['anio'] ?? 0));
                $repoLibros->guardar($libro);
                $mensaje = "Libro '{$libro->getTitulo()}' guardado con id {$libro->getId()}.";
            } elseif ($_POST['accion'] === 'eliminar') {
                $libro = $repoLibros->buscar((int)$_POST['id']);
                if (!$libro->estaDisponible()) {
                    throw new BibliotecaException("No se puede eliminar un libro prestado");
                }
                $repoLibros->eliminar($libro->getId());
                $mensaje = "Libro eliminado";
            }
        } catch (BibliotecaException $e) {
            $error = $e->getMessage();
        }
    }
    $busqueda = $_GET["q"] ?? "";
    if ($busqueda === "") {
        $libros = $repoLibros->todos();
    } else {
        $libros = $repoLibros->buscarPorTexto($busqueda);
    }
    require __DIR__ . '/../vistas/cabecera.php';
?>
<h2>Nuevo Libro</h2>
<form method="post" class="alta">
    <input type="hidden" name="accion" value="alta">
    <input type="text" name="titulo" placeholder="Titulo" required>
    <input type="text" name="autor" placeholder="Autor" required>
    <input type="text" name="anio" placeholder="Año" required>
    <button type="submit">Guardar</button>
</form>

<h2>Buscar Libro</h2>
<form method="get">
    <input type="text" name="q" value="<?= e($busqueda) ?>">
    <button type="submit">Buscar</button>
    <?php if($busqueda !== ""): ?>
        <a href="index.php">Mostrar todos</a>
    <?php endif; ?>
</form>

<?php if ($busqueda !== "" && count($libros) === 0): ?>
    <p>No hay libros que coincidan con «<?= e($busqueda) ?>»</p>
<?php endif; ?>

<h2>Catálogo (<?= count($libros) ?>)</h2>
<table>
    <tr><th>Id</th><th>Título</th><th>Autor</th><th>Año</th><th>Estado</th><th></th></tr>
    <?php foreach ($libros as $libro): ?>
        <tr>
            <td><?= $libro->getId() ?></td>
            <td><?=  e($libro->getTitulo()) ?></td>
            <td><?=  e($libro->getAutor()) ?></td>
            <td><?=  $libro->getAnio() ?></td>
            <td>
                <?php if ($libro->estaDisponible()): ?>
                    <span class="disponible">Disponible</span>
                <?php else: ?>
                    <span class="prestado">Prestado</span>
                <?php endif; ?>    
            </td>
            <td>
                <form method="post"> 
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidgden" name="id" value="<?=  $libro->getId() ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../vistas/pie.php'; ?>
<?php

    // Cargar de clases. El orden importa: Lo que otras clases necesitan.
    require_once __DIR__ . '/src/excepciones.php';
    require_once __DIR__ . '/src/Entidad.php';
    require_once __DIR__ . '/src/Libro.php';
    require_once __DIR__ . '/src/Socio.php';
    require_once __DIR__ . '/src/Prestamo.php';
    require_once __DIR__ . '/src/Repositorio.php';
    require_once __DIR__ . '/src/RepositorioJson.php';
    require_once __DIR__ . '/src/RepositoriosConcretos.php';
    require_once __DIR__ . '/src/Biblioteca.php';
  
    // Objetos compartidos por todas las páginas.
    $repoLibros = new RepositorioLibros(__DIR__ . '/data/libros.json');
    $repoSocios = new RepositorioSocios(__DIR__ . '/data/socios.json');
    $repoPrestamos = new RepositorioPrestamos(__DIR__ . '/data/prestamos.json');
    $biblioteca = new Biblioteca($repoLibros, $repoSocios, $repoPrestamos);

    // Escapa texto antes de mostrarlo en HTML (evita ña inyeccion de código)
    function e(string $texto):string {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }

    // Último recurso: cualquier excepción no captura por nosotros muestra 
    // un mensaje limpio.
    set_exception_handler(
        function (Throwable $e) {
            "http_response_code(500)";
            echo "<p class='error'>Error de la aplicación: " . e($e->getMessage()) . "</p>";
        }
    )
?>
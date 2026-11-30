<?php
    // Excepción base de la aplicación: todas las demás heredan de ella.
    class BibliotecaException extends Exception {}

    // Se lanza cuando un dato no cumple las reglas (titulo vacio, email mal escrito..)
    class ValidacionException extends BibliotecaException {}

    // Se lanza cuando se busca un id que no existe en el archivo JSON
    class NoEncontradoException extends BibliotecaException {}

    // Se lanza cuando se intenta prestar un libro que ya está prestado
    class NoDisponibleExeception extends BibliotecaException {}

    class LimitePrestamosException extends BibliotecaException {}
?>
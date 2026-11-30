<?php

    class RepositorioLibros extends RepositorioJson {

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Libro::fromArray($datos);
        }
    }

    class RepositorioPrestamos extends RepositorioJson {

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Prestamo::fromArray($datos);
        }
    }

    class RepositorioSocios extends RepositorioJson {

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Socio::fromArray($datos);
        }
    }
?>
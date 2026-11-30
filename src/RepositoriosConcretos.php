<?php

    class RepositorioLibros extends RepositorioJson {

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Libro::fromArray($datos);
        }
        public function buscarPorTexto(string $texto): array {
            $texto = trim($texto)  ;
            if ($texto === "") {
                return $this->todos();
            }
            $resultados = [];
            foreach ($this->todos() as $libro) {
                if (mb_stripos($libro->getTitulo(), $texto) !== false || mb_stripos($libro->getAutor(), $texto) !== false ) {
                    $resultados[] = $libro;
                }
            }
            return $resultados;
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
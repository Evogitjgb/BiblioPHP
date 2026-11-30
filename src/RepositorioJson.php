<?php

    // Clase abstracta que implementa la interfaz Repositorio 
    // Las clases hijas solo tienen que decir como se crea su entidad a partir de
    // un array

    abstract class RepositorioJson implements Repositorio {

        private string $archivo;

        public function __construct(string $archivo){
            // Si el archivo no existe se crea un array vacio
            if (!file_exists($archivo)) {
                $this->escribir([]);
            }
            $this->archivo = $archivo;
        }

        abstract protected function crearEntidad(array $datos): Entidad;

        public function todos():array {
            $entidades = [];
            foreach($this->leer() as $datos){
                $entidades[] = $this->crearEntidad($datos);
            }
            return $entidades;
        }

        public function buscar(int $id): Entidad {
            foreach($this->leer() as $datos) {
                if($datos['id'] === $id) {
                    return $this->crearEntidad($datos);
                }
            }
            throw new NoEncontradoException("No existe ningún registro con id {$id}.");
        }

        public function guardar(Entidad $entidad): void {
            $registros = $this->leer();

            if($entidad->getId() === null) {
                // Alta: se asigna el siguiente id libre.
                $entidad->setId($this->siguienteId($registros));
                $registros[] = $entidad->toArray();
            } else {
                // Modificacion: se sustituye el registro con el mismo id
                $encontrado = false;
                foreach ($registros as $i => $datos) {
                    if($datos['id'] === $entidad->getId()) {
                        $registros[$i] = $entidad->toArray();
                        $encontrado = true;
                    }
                }

                if (!$encontrado) {
                    throw new NoEncontradoException("No existe ningún registro con id {$entidad->getId()}");
                }
            }
            $this->escribir($registros);
        }

        #[Override]
        public function eliminar(int $id): void {
            $registros = $this->leer();
            $filtrados = array_filter($registros, fn($datos) => $datos['id'] === $id);

            if (count($filtrados) === count($registros)) {
                throw new NoEncontradoException("No existe ningún registro con id {$id}.");
            }

            // array_values reidexa el array para guarde la lista JSON
            $this->escribir(array_values($filtrados));
        }

        private function siguienteId(array $registros): int {
            $maximo = 0;
            foreach ($registros as $datos) {
                $maximo = max($maximo, $datos['id']);
            }
            return $maximo + 1;
        }

        private function leer(): array {
            $contenido = file_get_contents($this->archivo);

            if($contenido === false) {
                throw new BibliotecaException("No se puede leer el archivo {$this->archivo}.");
            }
            if (trim($contenido) === '') {
                return [];
            }

            try {
                return json_decode($contenido, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                throw new BibliotecaException("El archivo {$this->archivo} no contiene JSON válido");
            }
        }

        private function escribir(array $registros):void {
            $json = json_encode($registros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            // LOCK_EX evita que dos peticiones escriban el archivo a la vez.
            if (file_put_contents($this->archivo, $json, LOCK_EX) === false) {
                throw new BibliotecaException("No se puede escribir el archivo {$this->archivo}");
            }
        }
    } 
?>
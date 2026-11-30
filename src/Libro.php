<?php
    class Libro extends Entidad {

        private string $titulo;
        private string $autor;
        private int $anio;
        private bool $disponible = true;

        public function __construct(string $titulo, string $autor, int $anio){
            $titulo = trim($titulo);
            $autor = trim($autor);

            if ($titulo === '') {
                throw new ValidacionException("El titulo es obligatorio.");
            }
            if ($autor === '') {
                throw new ValidacionException("El autor es obligatorio");
            }
            if ($anio < 1450 || $anio > (int)date('Y')) {
                throw new ValidacionException("El año de publicación no es válido");
            }

            $this->titulo = $titulo;
            $this->autor = $autor;
            $this->anio = $anio;
        }

        public function getTitulo():string {
            return $this->titulo;
        }

        public function getAutor():string {
            return $this->autor;
        }

        public function getAnio(): int {
            return $this->anio;
        }

        public function estaDisponible(): bool {
            return $this->disponible;
        }

        public function marcarPrestado(): void {
            if (!$this->disponible) {
                throw new NoDisponibleExeception("El libro '{$this->titulo}' ya está prestado");
            }
            $this->disponible = false;
        }

        public function marcarDevuelto(): void {
            $this->disponible = true;
        }

        public function toArray(): array {
            return [
                'id'=>$this->id,
                'titulo'=>$this->titulo,
                'autor'=>$this->autor,
                'anio'=>$this->anio,
                'disponible'=>$this->disponible
            ];
        }

        // Método estático: crea un libro a partir de los datos leidos del JSON
        public static function fromArray(array $datos):Libro {
            $libro = new Libro($datos['titulo'],$datos['autor'],(int)$datos['anio']);
            $libro->setId((int)$datos['id']);
            $libro->disponible = (bool)$datos['disponible'];
            return $libro;
        }
    }

?>
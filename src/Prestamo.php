<?php

    class Prestamo extends Entidad {

        private int $libroId;
        private int $socioId;
        private string $fechaPrestamo;
        private ?string $fechaDevolucion = null;
        public const DIAS_PRESTAMO = 15;

        public function __construct(int $libroId, int $socioId, ?string $fechaPrestamo = null){
            $this->libroId = $libroId;
            $this->socioId = $socioId;
            //Si no indica fecha, se usa la de hoy.
            $this->fechaPrestamo = $fechaPrestamo ?? date('d-m-Y');        
        }

        public function getLibroId(): int {
            return $this->libroId;
        }

        public function getSocioId(): int {
            return $this->socioId;
        }

        public function getFechaPrestamo(): string {
            return $this->fechaPrestamo;
        }

        public function getFechaLimite(): string {
            $fechaInicio = new DateTime($this->getFechaPrestamo());
            $fechaInicio->modify("+" .self::DIAS_PRESTAMO. " days");
            return $fechaInicio->format("d-m-Y");
        }

        public function getFechaDevolucion(): ?string {
            return $this->fechaDevolucion;
        }

        public function estaActivo(): bool {
            return $this->fechaDevolucion === null;
        }

        public function estaVencido(): bool {
            $fechaLimite = new DateTime($this->getFechaLimite());
            $fechaActual = new DateTime();
            if ($this->estaActivo() === true && $fechaActual > $fechaLimite) {
                return true;
            } else {
                return false;
            }
        }

        public function registrarDevolucion():void {
            if(!$this->estaActivo()) {
                throw new BibliotecaException("Este prestamo ya estaba devuelto");
            }
            $this->fechaDevolucion = date('d-m-Y');
        }

        public function toArray():array {
            return [
                'id'=>$this->id,
                'libroId'=>$this->libroId,
                'socioId'=>$this->socioId,
                'fechaPrestamo'=>$this->fechaPrestamo,
                'fechaDevolucion'=>$this->fechaDevolucion,
            ];
        }

        public static function fromArray(array $datos): Prestamo {
            $prestamo = new Prestamo ((int)$datos['libroId'], (int)$datos['socioId'], $datos['fechaPrestamo']);
            $prestamo->setId((int)$datos['id']);
            $prestamo->fechaDevolucion = $datos['fechaDevolucion'];
            return $prestamo;
        }
    }
?>
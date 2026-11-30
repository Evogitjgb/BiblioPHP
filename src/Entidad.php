<?php
    // Clase abstracta: no se puede instanciar. Define lo que es común a Libro, 
    // Socio y Prestamo.

    abstract class Entidad {
        protected ?int $id = null;

        public function getId(): ?int {
            return $this->id;
        }

        public function setId(int $id): void {
            $this->id = $id;
        }

        abstract public function toArray(): array;
    }
?>
<?php

    interface Repositorio {
        public function todos(): array;

        public function buscar(int $id): Entidad;

        public function guardar(Entidad $entidad):void;

        public function eliminar(int $id): void;
    }

?>
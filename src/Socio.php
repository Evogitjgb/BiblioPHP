<?php

    class Socio extends Entidad {

            private string $nombre;
            private string $email;

            public function __construct(string $nombre, string $email){
                $nombre = trim($nombre);
                $email = trim($email);

                if ($nombre === '') {
                    throw new ValidacionException("El nombre es obligatorio.");
                }
                if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                    throw new ValidacionException("El email no es válido");
                }

                $this->nombre = $nombre;
                $this->email = $email;
            }

            public function getNombre():string {
                return $this->nombre;
            }

            public function getEmail():string {
                return $this->email;
            }

            public function toArray():array {
                return [
                    'id'=>$this->id,
                    'nombre'=>$this->nombre,
                    'email'=>$this->email,
                ];
            }

            public static function fromArray(array $datos): Socio {
                $socio = new Socio($datos['nombre'],$datos['email']);
                $socio->setId((int)$datos['id']);
                return $socio;
            }
    }    
?>
<?php

    class FormaDeVida extends EntidadEstelar
    {
        private $dieta;

        public function __construct($id, $nombre, $planeta, $nivel, $dieta)
        {
            $this->tipo = 'FormaDeVida';
            
            parent::__construct($id, $nombre, $planeta, $nivel);
            $this->dieta = $dieta;
        }
        
        public function getTipo(){
            return "FormaDeVida";
        }

        public function getAtributoEspecial() { return $this->dieta; }

        public function reaccionar()
        {
            return "Emite un pulso electromagnético";
        }
}

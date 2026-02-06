<?php

class ArtefactoAntiguo extends EntidadEstelar
{
    private $antiguedad;

    public function __construct($id, $nombre, $planeta, $nivel, $antiguedad)
    {
        $this->tipo = 'ArtefactoAntiguo';
        
        parent::__construct($id, $nombre, $planeta, $nivel);
        $this->antiguedad = $antiguedad;
    }

    public function getAtributoEspecial() { return $this->antiguedad; }

    public function reaccionar()
    {
        return "Reproduce un mensaje en una lengua muerta";
    }
}

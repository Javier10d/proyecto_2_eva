<?php

class MineralRaro extends EntidadEstelar
{
    private $dureza;

    public function __construct($id, $nombre, $planeta, $nivel, $dureza)
    {
        $this->tipo = 'MineralRaro';
        
        parent::__construct($id, $nombre, $planeta, $nivel);
        $this->dureza = $dureza;
    }

    public function getTipo()
    {
        return 'MineralRaro';
    }
    public function getAtributoEspecial() { return $this->dureza; }

    public function reaccionar()
    {
        return "Brilla con intensidad azulada";
    }
}

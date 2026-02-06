<?php

abstract class EntidadEstelar implements iInteractuable
{
    protected $id;
    protected $nombre;
    protected $planeta;
    protected $nivel;

    public function __construct($id, $nombre, $planeta, $nivel)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->planeta = $planeta;
        $this->nivel = $nivel;
    }

    public function getId()
    {
        return $this->id;
    }
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getPlaneta()
    {
        return $this->planeta;
    }
    public function getNivel()
    {
        return $this->nivel;
    }

    public function setNombre($n)
    {
        $this->nombre = $n;
    }
    public function setPlaneta($p)
    {
        $this->planeta = $p;
    }
    public function setNivel($n)
    {
        $this->nivel = $n;
    }

    protected $tipo;

    public function getTipo()
    {
        return $this->tipo;
    }
}

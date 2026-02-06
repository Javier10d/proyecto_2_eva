<?php

interface iGestor
{
    public function obtenerTodos();
    public function guardar($entidad);
    public function buscar($id);
    public function editar($entidad);
    public function eliminar($id);
}

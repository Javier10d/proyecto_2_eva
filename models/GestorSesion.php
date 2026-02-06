<?php

class GestorSesion implements iGestor
{
    public function __construct()
    {
        if (!isset($_SESSION['entidades'])) {
            $_SESSION['entidades'] = [];
        }

        if (!isset($_SESSION['contador'])) {
            $_SESSION['contador'] = 1;
        }
    }

    public function obtenerTodos()
    {
        return $_SESSION['entidades'];
    }

    public function guardar($entidad)
    {
        $_SESSION['entidades'][] = $entidad;
    }

    public function buscar($id)
    {
        foreach ($_SESSION['entidades'] as $e) {
            if ($e->getId() == $id) return $e;
        }
        return null;
    }

    public function editar($entidad)
    {
        foreach ($_SESSION['entidades'] as $i => $e) {
            if ($e->getId() == $entidad->getId()) {
                $_SESSION['entidades'][$i] = $entidad;
            }
        }
    }

    public function eliminar($id)
    {
        foreach ($_SESSION['entidades'] as $i => $e) {
            if ($e->getId() == $id) {
                unset($_SESSION['entidades'][$i]);
                $_SESSION['entidades'] = array_values($_SESSION['entidades']);
            }
        }
    }

    public function siguienteId()
    {
        return $_SESSION['contador']++;
    }

    
}

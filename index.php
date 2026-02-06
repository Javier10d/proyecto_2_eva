<?php
require 'autoload.php';
session_start();

$gestor = new GestorSesion();
$controller = new EntidadController($gestor);

$accion = $_GET['accion'] ?? 'index';

switch ($accion) {
    case 'crear': $controller->crear(); break;
    case 'editar': $controller->editar(); break;
    case 'eliminar': $controller->eliminar(); break;
    case 'reaccionar': $controller->reaccionar(); break;
    default: $controller->index();
}


<?php

spl_autoload_register(function ($class) {
    $rutas = ['controllers/', 'models/'];

    foreach ($rutas as $ruta) {
        $archivo = $ruta . $class . '.php';
        if (file_exists($archivo)) {
            require_once $archivo;
            return;
        }
    }
});

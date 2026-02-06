<?php

class EntidadController
{
    private $gestor;

    public function __construct(iGestor $gestor)
    {
        $this->gestor = $gestor;
    }

    public function index()
    {
        $elementos = $this->gestor->obtenerTodos();

        if (!empty($_GET['filtro'])) {
            $tipoFiltro = $_GET['filtro'];

            $elementos = array_filter($elementos, function ($e) use ($tipoFiltro) {
                return get_class($e) === $tipoFiltro;
            });
        }

        $porPagina = 3;
        $totalElementos = count($elementos);
        $totalPaginas = ceil($totalElementos / $porPagina);

         $paginaActual = $_GET['pagina'] ?? 1;

        if ($paginaActual < 1){$paginaActual = 1;}
        if ($paginaActual > $totalPaginas){$paginaActual = $totalPaginas;}

        $inicio = ($paginaActual - 1) * $porPagina;

        $elementos = array_slice($elementos, $inicio, $porPagina);

        include 'views/listar.php';
    }


    public function crear()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $this->gestor->siguienteId();
            $tipo = $_POST['tipo'];
            $nombre = $_POST['nombre'];
            $planeta = $_POST['planeta'];
            $nivel = $_POST['nivel'];
            $atributo = $_POST['atributoEspecial'] ?? $_POST['atributo'];

            if ($tipo === 'FormaDeVida') {
                $entidad = new FormaDeVida($id, $nombre, $planeta, $nivel, $atributo);
            } elseif ($tipo === 'MineralRaro') {
                $entidad = new MineralRaro($id, $nombre, $planeta, $nivel, $atributo);
            } else {
                $entidad = new ArtefactoAntiguo($id, $nombre, $planeta, $nivel, $atributo);
            }

            $this->gestor->guardar($entidad);
            header('Location: index.php');
            exit;
        }

        include 'views/crear.php';
    }

    public function editar()
    {
        $entidad = $this->gestor->buscar($_GET['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $entidad->setNombre($_POST['nombre']);
            $entidad->setPlaneta($_POST['planeta']);
            $entidad->setNivel($_POST['nivel']);

            $this->gestor->editar($entidad);
            header('Location: index.php');
            exit;
        }

        include 'views/editar.php';
    }

    public function eliminar()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->gestor->eliminar($id);
        }
        header('Location: index.php');
        exit;
    }

    public function reaccionar()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $entidad = $this->gestor->buscar($id);

        if (!$entidad) {
            header('Location: index.php');
            exit;
        }

        include 'views/reaccionar.php';
    }
}

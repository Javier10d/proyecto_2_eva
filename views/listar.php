<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="css/listar.css">
</head>

<body>

<h2>Lista entidades</h2>

<div class="barra-superior">

    <a href="index.php?accion=crear" class="boton-neon">Nueva entidad</a>

    <form method="get" class="filtro-form">
        <input type="hidden" name="accion" value="index">

        <select name="filtro" class="boton-neon">
            <option value="">-- Filtrar tipo --</option>

            <option value="FormaDeVida"
                <?= (($_GET['filtro'] ?? '') == 'FormaDeVida') ? 'selected' : '' ?>>
                Forma de Vida
            </option>

            <option value="MineralRaro"
                <?= (($_GET['filtro'] ?? '') == 'MineralRaro') ? 'selected' : '' ?>>
                Mineral Raro
            </option>

            <option value="ArtefactoAntiguo"
                <?= (($_GET['filtro'] ?? '') == 'ArtefactoAntiguo') ? 'selected' : '' ?>>
                Artefacto Antiguo
            </option>

        </select>

        <button type="submit" class="boton-neon">Filtrar</button>
    </form>

    <a href="index.php" class="boton-neon">Quitar filtro</a>

</div>

<br>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Tipo</th>
        <th>Nombre</th>
        <th>Planeta</th>
        <th>Atributo especial</th>
        <th>Nivel</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($elementos as $elemento): ?>
        <tr>
            <td><?= $elemento->getId() ?></td>
            <td><?= get_class($elemento) ?></td>
            <td><?= $elemento->getNombre() ?></td>
            <td><?= $elemento->getPlaneta() ?></td>
            <td><?= $elemento->getAtributoEspecial() ?></td>

            <td class="<?= $elemento->getNivel() < 3 ? 'nivel-bajo' : '' ?>">
                <?= $elemento->getNivel() ?>
            </td>

            <td>
                <a href="index.php?accion=reaccionar&id=<?= $elemento->getId() ?>" class="accion reaccionar">Reaccionar</a>
                <a href="index.php?accion=editar&id=<?= $elemento->getId() ?>" class="accion editar">Editar</a>
                <a href="index.php?accion=eliminar&id=<?= $elemento->getId() ?>" class="accion eliminar">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<br>

<div class="paginador">

    <?php if ($paginaActual > 1): ?>
        <a href="index.php?pagina=<?= $paginaActual - 1 ?>&filtro=<?= $_GET['filtro'] ?? '' ?>">Anterior</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <a href="index.php?pagina=<?= $i ?>&filtro=<?= $_GET['filtro'] ?? '' ?>"
           class="<?= $i == $paginaActual ? 'activo' : '' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($paginaActual < $totalPaginas): ?>
        <a href="index.php?pagina=<?= $paginaActual + 1 ?>&filtro=<?= $_GET['filtro'] ?? '' ?>">Siguiente</a>
    <?php endif; ?>

</div>

</body>
</html>

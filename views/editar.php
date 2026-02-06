<?php
$tipoSeleccionado = $_GET['tipo'] ?? $entidad->getTipo();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar entidad</title>
    <link rel="stylesheet" href="css/editar.css">
</head>
<body>

<h2>Editar entidad</h2>

<form method="GET" action="index.php">
    <input type="hidden" name="accion" value="editar">
    <input type="hidden" name="id" value="<?= $entidad->getId() ?>">

    <label>
        Tipo
        <select name="tipo" onchange="this.form.submit()" required>
            <option value="FormaDeVida" <?= $tipoSeleccionado === 'FormaDeVida' ? 'selected' : '' ?>>Forma de vida</option>
            <option value="MineralRaro" <?= $tipoSeleccionado === 'MineralRaro' ? 'selected' : '' ?>>Mineral raro</option>
            <option value="ArtefactoAntiguo" <?= $tipoSeleccionado === 'ArtefactoAntiguo' ? 'selected' : '' ?>>Artefacto antiguo</option>
        </select>
    </label>
</form>

<br>

<form method="POST" action="index.php?accion=editar&id=<?= $entidad->getId() ?>">

    <input type="hidden" name="tipo" value="<?= $tipoSeleccionado ?>">

    <label>
        Nombre
        <input type="text" name="nombre" value="<?= $entidad->getNombre() ?>" required>
    </label>

    <label>
        Planeta
        <input type="text" name="planeta" value="<?= $entidad->getPlaneta() ?>" required>
    </label>

    <label>
        Nivel estelar
        <input type="number" name="nivel" min="1" max="10" value="<?= $entidad->getNivel() ?>" required>
    </label>

    <label>
        <?php if ($tipoSeleccionado === 'FormaDeVida'): ?>
            Dieta
        <?php elseif ($tipoSeleccionado === 'MineralRaro'): ?>
            Dureza
        <?php elseif ($tipoSeleccionado === 'ArtefactoAntiguo'): ?>
            Antigüedad
        <?php endif; ?>

        <input type="text" name="atributoEspecial"
               value="<?= $entidad->getAtributoEspecial() ?>" required>
    </label>

    <button type="submit">Guardar cambios</button>

</form>

</body>
</html>


</body>
</html>


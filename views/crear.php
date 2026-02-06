<?php
$tipo = $_GET['tipo'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear entidad</title>
    <link rel="stylesheet" href="css/crear.css">
</head>
<body>

<h1>Crear nueva entidad</h1>

<form method="GET" action="index.php">
    <input type="hidden" name="accion" value="crear">

    <label>
        Tipo
        <select name="tipo" onchange="this.form.submit()" required>
            <option value="">-- Selecciona --</option>
            <option value="FormaDeVida" <?= $tipo === 'FormaDeVida' ? 'selected' : '' ?>>Forma de vida</option>
            <option value="MineralRaro" <?= $tipo === 'MineralRaro' ? 'selected' : '' ?>>Mineral raro</option>
            <option value="ArtefactoAntiguo" <?= $tipo === 'ArtefactoAntiguo' ? 'selected' : '' ?>>Artefacto antiguo</option>
        </select>
    </label>
</form>

<br>

<form method="POST" action="index.php?accion=crear">

    <input type="hidden" name="tipo" value="<?= $tipo ?>">

    <label>
        Nombre
        <input type="text" name="nombre" required>
    </label>

    <label>
        Planeta
        <input type="text" name="planeta" required>
    </label>

    <label>
        Nivel estelar
        <input type="number" name="nivel" min="1" max="10" required>
    </label>

    <?php if ($tipo): ?>
        <label>
            <?php if ($tipo === 'FormaDeVida'): ?>
                Dieta
            <?php elseif ($tipo === 'MineralRaro'): ?>
                Dureza
            <?php elseif ($tipo === 'ArtefactoAntiguo'): ?>
                Antigüedad
            <?php endif; ?>

            <input type="text" name="atributoEspecial" required>
        </label>

        <button type="submit">Crear</button>
    <?php endif; ?>

</form>

</body>
</html>




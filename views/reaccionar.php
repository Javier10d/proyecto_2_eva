<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reacción</title>
    <link rel="stylesheet" href="css/reaccionar.css">
</head>
<body>

<h2>Reacción</h2>

<div class="reaccion">
    <?php if ($entidad->getTipo() === 'FormaDeVida'): ?>
        <p class="pulso">Emite un pulso electromagnético</p>

    <?php elseif ($entidad->getTipo() === 'MineralRaro'): ?>
        <p class="pulso">Brilla con intensidad azul</p>

    <?php elseif ($entidad->getTipo() === 'ArtefactoAntiguo'): ?>
        <p class="pulso">Se activa un mecanismo ancestral</p>

    <?php else: ?>
        <p class="pulso">La entidad no presenta reacción visible</p>
    <?php endif; ?>
</div>

<br>

<a href="index.php">Volver</a>

</body>
</html>

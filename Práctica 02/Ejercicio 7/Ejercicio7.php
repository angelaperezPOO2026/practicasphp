<?php
$ancho = 340;
$colorFondo= "#E8F5EE";
$colorBorde = "#167D57";
$texto = "Esta tarjeta está estilizada con variables de PHP.";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 7</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .tarjeta {
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }
        .tarjeta h4 {margin-top: 0;}
    </style>
</head>
<body>
    <div class="tarjeta"
    style="width: <?= $ancho ?>px;
           background-color: <?= $colorFondo ?>;
           border: 2px solid <?= $colorBorde ?>;">
    <h4 style="color: <?= $colorBorde ?>;">Tarjeta Dinámica</h4>
    <p><?= $texto ?></p>
    <small>Ancho asignado: <?= $ancho ?> píxeles</small>
    </div>
</body>
</html>
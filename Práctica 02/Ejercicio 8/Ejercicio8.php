<?php
$tipo = "aviso";
$ancho = 420;
$titulo = "Aviso importante";
$texto = "La practica 02 se entrega el viernes.";
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Ejercicio 8</title>
        <link rel="stylesheet" href="estilos.css">
    </head>
    <body>
        <div class="tarjeta <?= $tipo ?>" style="width: <?= $ancho?> px;">
            <h4><?= $titulo ?></h4>
            <p><?= $texto ?></p>
            <small>Ancho asignado: <?= $ancho ?> píxeles</small>
        </div>
    </body>
</html>
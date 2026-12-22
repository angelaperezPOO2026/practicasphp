<?php
$curso= "Curso profesional de PHP";
$horas= 120;
$aula= "Aula 3";
$version= phpversion();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Ejercicio 2</title>
        <link rel="stylesheet" href="estilos.css">
    </head>
    <body>
        
    <h3 class="titulo">Ficha del Curso</h3>
    <table class="tabla">
        <tr><th>Dato</th><th>Valor</th></tr>
        <tr><td>Curso</td><td><?= $curso ?></td></tr>
        <tr><td>Horas</td><td><?= $horas?></td></tr>
        <tr><td>Aula</td><td><?= $aula?></td></tr>
        <tr><td>Versión de PHP</td><td><?= $version?></td></tr>
    </table>
    </body>
</html>
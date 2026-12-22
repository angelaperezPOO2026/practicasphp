<?php
$equipo = "Aula 3 · Puesto 12";
$editor= "Visual Studio Code";
$navegador= "Google Chrome";
$version= phpversion();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .tabla th, .tabla td {border-color: #1F5FAE;}
        .tabla th {background-color: #1F5FAE;}
        .tabla td:first-child {font-weight:bold;}
        .titulo {color: #1F5FAE;} 
    </style>
</head>
<body>
    <h3 class="titulo">Mi Puesto de Trabajo</h3>
    <table class="tabla">
        <tr><th>Elemento</th><th>Detalle</th></tr>
        <tr><td>Equipo</td><td><?= $equipo ?></td></tr>
        <tr><td>Editor</td><td><?= $editor?></td></tr>
        <tr><td>Navegador</td><td> <?= $navegador?></td></tr>
        <tr><td>Versión de PHP</td><td><?= $version?></td></tr>
    </table>
</body>
</html>
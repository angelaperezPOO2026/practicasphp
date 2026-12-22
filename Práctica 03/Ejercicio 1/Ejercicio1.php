<?php
$servidor = "Apache 2.4 (Laragon)";
$versionPHP = phpversion();
$docente = "Ramón Abramo";
$centro = "ALPE Formación";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .tabla {
            border-collapse: collapse;
            width: 380px;
            font-family: sans-serif;
        }
        .tabla th, .tabla td {
            border: 1px solid #167D57;
            padding: 8px 12px;
        }
        .tabla th {
            background-color: #167D57;
            color: #FFFFFF;
            text-align: left;
        }
        .tabla tr:nth-child(even) {background-color: #F4F7F9;}
        .titulo {font-family: sans-serif; color: #167D57;}
    </style>      
</head>
<body>
    <h3 class="titulo">Entorno de Desarrollo Web</h3>
    <table class="tabla">
        <tr><th>Parametro</th><th>Valor registrado</th></tr>
        <tr><td>Servidor Web</td><td><?= $servidor?></td></tr>
        <tr><td>Versión de PHP</td><td><?= $versionPHP?></td></tr>
        <tr><td>Profesor</td><td><?= $docente?></td></tr>
        <tr><td>Centro de Estudios</td><td><?= $centro?></td></tr>
    </table>
</body>
</html>
    
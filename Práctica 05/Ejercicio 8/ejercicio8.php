<?php
const PESO_EXAMEN = 0.5;
const PESO_PRACTICAS = 0.3;
const PESO_TRABAJO = 0.2;

$alumno = "Carlos Pérez";
$modulo = "Bases de datos";

$examen = 4.5;
$practicas = 6.0;
$trabajo = 7.0;

$media = $examen*PESO_EXAMEN + $practicas*PESO_PRACTICAS + $trabajo*PESO_TRABAJO;

if ($media >=5 && $examen>=4){
    $clase = "ok";
    $mensaje = "Aprobado";
}elseif ($media>=5){
    $clase = "aviso";
    $mensaje = "Repetir el examen";
}else {
    $clase = "ko";
    $mensaje = "Suspenso";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8</title>
    <style>
        body{
        font-family: sans-serif;
        background-color: #F4F7F6;
        padding: 24px;
        }
        .caja {
            width: 440px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }
        .titulo {margin-top: 0; color: #1F5FAE;}
        .tabla{border-collapse: collapse; width: 100%; margin: 12px 0;}
        .tabla th, .tabla td {border: 1px solid #D5DEE3; padding: 6px 10px; text-align:left;}
        .tabla th {background-color: #1F5FAE; color: #FFFFFF;}
        .tabla td.num {text-align: right;}
        .ok, .ko, .aviso {padding: 8px 12px; border-radius: 4px; font-weight: bold;}
        .ok {color: #167D57; background-color: #E8F5EE; border-left: 5px solid #167D57;}
        .ko {color: #B3261E; background-color: #FDECEA; border-left: 5px solid #B3261E;}
        .aviso {color: #8A5A00; background-color: #FFF4D6; border-left: 5px solid #B26A00;}
    </style>
</head>
<body>
    <div class="caja">
       <h3 class="titulo">Evaluación del módulo</h3>
       <table class="tabla">
        <tr><th>Dato</th><th>Valor</th></tr>
        <tr><td>Alumno</td><td> <?= $alumno ?></td></tr>
        <tr><td>Módulo</td><td> <?= $modulo ?></td></tr>
        <tr><td>Examen (50%)</td><td class = "num"> <?= number_format($examen, 1, ",",".") ?></td></tr>
        <tr><td>Prácticas (30%)</td><td class = "num"> <?= number_format($practicas, 1, ",",".") ?></td></tr>
        <tr><td>Trabajo (20%)</td><td class = "num"> <?= number_format($trabajo, 1, ",",".") ?></td></tr>
        <tr><td>Nota media</td><td class = "num"> <?= number_format($media, 2, ",",".") ?></td></tr>
       </table>

       <p class="<?= $clase ?>"> <?= $mensaje?></p>

 
    </div>
    
</body>
</html>
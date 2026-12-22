<?php
$capitalInicial = 1000.00;
$interesAnual = 3.5; //%
$años = 5;

$capitalFinal = $capitalInicial * pow((1 + $interesAnual/100), $años);
$interesesGanados = $capitalFinal - $capitalInicial;
$rentabilidad = $interesesGanados / $capitalInicial * 100;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo {color: #1F5FAE;}
        .caja {border-color: #1F5FAE;}
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Interés compuesto</h3>
        <table class="tabla">
            <tr><th>Concepto</th><th>Valor</th></tr>
            <tr><td>Capital inicial</td><td class="num"><?php echo number_format($capitalInicial, 2, ',', '.'); ?> €</td></tr>
            <tr><td>Interés anual</td><td class="num"><?php echo $interesAnual; ?>%</td></tr>
            <tr><td>Años</td><td class="num"><?php echo $años; ?></td></tr>
            <tr><td>Capital final</td><td class="num"><?php echo number_format($capitalFinal, 2, ',', '.'); ?> €</td></tr>
            <tr><td>Intereses ganados</td><td class="num"><?php echo number_format($interesesGanados, 2, ',', '.'); ?> €</td></tr>
            <tr><td>Rentabilidad</td><td class="num"><?php echo number_format($rentabilidad, 2, '.', ','); ?>%</td></tr>
        </table>
    </div>
    
</body>
</html>
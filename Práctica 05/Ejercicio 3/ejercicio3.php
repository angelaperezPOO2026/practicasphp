<?php
define("IVA", 21);

$portatiles = 2;
$ratones= 5;
$monitores= 2;
$precioPortatil= 549.00;
$precioRaton= 12.50;
$precioMonitor= 139.00;

$subtotal= $portatiles*$precioPortatil+$ratones*$precioRaton+$monitores*$precioMonitor;
$descuento= $subtotal>1000 ? $subtotal*-0.10 : 0;

$baseImponible = $subtotal+$descuento;
$iva= $baseImponible * IVA/100;
$total= $baseImponible+$iva;
?>


<!DOCTYPE html>
<html lang="es">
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
        <h3 class="titulo">Presupuesto de material informático</h3>
        <table class="tabla">
            <tr><th>Concepto</th><th>Importe</th></tr>
            <tr><td>Portátiles</td><td class="num"><?= $portatiles ?> ud.</td></tr>
        <tr><td>Ratones</td><td class="num"><?= $ratones?> ud.</td></tr>
            <tr><td>Monitores</td><td class="num"><?= $monitores?> ud.</td></tr>
            <tr><td>Subtotal</td><td class="num"><?= number_format($subtotal, 2, ',', '.') ?> euros</td></tr>
            <tr><td>Descuento</td><td class="num"><?= number_format($descuento, 2, ',', '.') ?> euros</td></tr>
            <tr><td>Base imponible</td><td class="num"><?= number_format($baseImponible, 2, ',', '.') ?> euros</td></tr>
            <tr><td>Iva (<?=IVA?>%)</td><td class="num"><?= number_format($iva, 2, ',', '.') ?> euros</td></tr>
            <tr><td>Total</td><td class="num"><?= number_format($total, 2, ',', '.') ?> euros</td></tr>
        </table>
    </div>
</body>
</html>
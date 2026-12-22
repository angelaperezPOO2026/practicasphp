<?php
const SEG_SOCIAL = 6.35;
$salario = 1800.00;

$tipoIRPF = match (true){
    $salario >=2500 => 24,
    $salario >=1500 => 15,
    $salario >= 1000 => 10,
    default => 2
};

$seguridadSocial = -($salario*SEG_SOCIAL/100);
$IRPF = -($salario*$tipoIRPF/100);
$neto = $salario+$seguridadSocial+$IRPF;

$neto >= 1400 ? $color = "#167D57" : $color = "#B3261E";


$empleado = "Marta Ruiz";
$puesto = "Desarrolladora web";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9</title>
    <link rel="stylesheet" href = "estilos.css">
    <style>
        .titulo (color: #1F5FAE; )
    </style>
</head>
<body>

<div class="caja">
    <h3 class="titulo">Nómina simplificada</h3>
    <table class="tabla">
        <tr><th>Concepto</th><th>Importe</th></tr>
        <tr><td>Empleado</td><td><?= $empleado ?></td></tr>
        <tr><td>Puesto</td><td><?= $puesto ?></td></tr>
        <tr><td>Salario bruto</td><td class="num"><?= number_format($salario, 2, ",",".") ?> euros</td></tr>
        <tr><td>Seguridad Social (<?= $seguridadSocial?> %)</td><td class="num"><?= number_format($seguridadSocial, 2, ",",".") ?> euros</td></tr>
        <tr><td>IRPF (<?= $tipoIRPF?> %)</td><td class= "num"> <?= number_format($IRPF, 2, ",",".")?> euros</td></tr>
    </table>
    <p>Neto a percibir:
        <strong style="color: <?= $color ?>;"><?= number_format($neto, 2, ",",".") ?> euros</strong>
    </p>
</div>
</body>
</html>

<?php
$a = 16;
$b = 4;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .caja {
            width: 380px;
            background-color: #FFFFFF;
            border: 2px solid #167D57;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }
        .titulo {margin-top: 0; color: #167D57;}
        .tabla {border-collapse: collapse; width: 100%; margin: 12px 0;}
        .tabla th, .tabla td {border: 1px solid #D5DEE3; padding: 6px 10px; text-align: left;}
        .tabla th {background-color: #167D57; color: #FFFFFF;}
        .tabla td.num {text-align: right;}
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Operaciones aritméticas (a = <?= $a ?>, b = <?= $b ?>)</h3>
        <table class="tabla">
            <tr><th>Operación</th><th>Resultado</th></tr>
            <tr><td>Suma (a + b)</td><td class="num"><?= $a + $b ?></td></tr>
            <tr><td>Resta (a - b)</td><td class="num"><?= $a - $b ?></td></tr>
            <tr><td>Multiplicación (a * b)</td>
                <td class="num"><?= $a * $b ?></td></tr>
            <tr><td>División (a / b)</td><td class="num"><?= $a / $b ?></td></tr>
            <tr><td>Resto (a % b)</td><td class="num"><?= $a % $b ?></td></tr>
            <tr><td> Valor absoluto |b - a|</td>
                <td class="num"><?= abs($b - $a) ?></td></tr>
            <tr><td>Raíz cuadrada (√a)</td><td class="num"><?= sqrt($a) ?></td></tr>
            <tr><td>Potencia (a^b)</td>
                <td class="num"><?= number_format($a**$b, 0, ',', '.') ?></td></tr>
        </table>
    </div>
</body>
</html>
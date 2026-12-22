<?php
$tipo = "senior";
$entradas = 3;
$dia = "miercoles";

$precio= match($tipo) {
    "adulto" => 9.00,
    "infantil" => 6.00,
    "senior" => 5.50,
    default => 9.00
};

$descuento = ($dia == "miercoles") ? 50 : 0;

$total= $precio*$entradas - ($descuento/100 * $precio*$entradas);

if ($descuento == 50) {
    $clase = "ok";
    $mensaje= "Día del espectador";
} else {
    $clase = "aviso";
    $mensaje = "No es el día del espectador";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo {color: #1F5FAE; }
        .caja {border-color: #1F5FAE;}
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Entradas del cine</h3>
        <table class="tabla">
            <tr><th>Dato</th><th>Valor</th></tr>
            <tr><td>Tipo de entrada</td><td><?php echo $tipo; ?></td></tr>
            <tr><td>Entradas</td><td class="num"><?= $entradas ?></td></tr>
            <tr><td>Precio unitario</td><td class="num"><?= number_format($precio, 2, ",",".") ?>€</td></tr>
            <tr><td>Día</td><td><?= $dia ?></td></tr>
            <tr><td>Descuento</td><td class="num"><?= $descuento?>%</td></tr>
            <tr><td>Total</td><td class="num"><?= number_format($total, 2, ",",".")?>€</td></tr>
        </table>
        <p class="<?=$clase?>"><?= $mensaje?> </p>
    </div>
</body>
</html>


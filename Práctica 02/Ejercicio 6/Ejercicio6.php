<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .ficha strong {color: #1F5FAE;}
    </style>
</head>
<body>
    <div class="ficha">
        <?php
        define ("PI", 3.14159265);
        $radio= 25;
        define ("VUELTAS", 3);
        $perimetro= 2 * PI * $radio;
        $area= PI * ($radio**2);
        $recorrido= $perimetro * VUELTAS;

        echo "<h3>Pista Circular (Radio = $radio m)</h3>";
        echo "Perimetro: <strong>" 
        . number_format($perimetro, 2, ",", ".") . " m</strong><br>";
        echo "Area: <strong>"
        . number_format($area, 2, ",", ".") . " m²</strong><br>";
        echo "Recorrido en 3 vueltas: <strong>" 
        . number_format($recorrido, 2, ",", ".") . " m</strong><br>";
        ?>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .ficha{
            width: 380px;
            background-color: #FFFFFF;
            border: 2px solid #167D57;
            border-radius: 8px;
            padding: 16px;
        }
        .ficha h3{margin-top: 0; color: #167D57;}
    </style>
</head>
<body>
    <div class="ficha">
        <?php
        define ("PI", 3.14159265);
        $radio= 7;
        $perimetro= 2 * PI * $radio;
        $area= PI * ($radio ** 2);

        echo "<h3>Cálculos para un Círculo (Radio = $radio cm)</h3>";
        echo "Perímetro: <strong>"
            . number_format($perimetro, 2) . "cm</strong><br>";
        echo "Área : <strong>"
            . number_format($area, 2) . "cm²</strong>";
        ?>
    </div>
</body>
</html>
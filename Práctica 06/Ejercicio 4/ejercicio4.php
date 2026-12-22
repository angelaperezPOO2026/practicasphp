<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="caja">
        <h3 class="titulo">División segura</h3>
        <?php
        $dividendo = 50;
        $divisor = 7;

        if ($divisor === 0){
            echo "<p class='error'>Error: División entre cero no permitida </p>";
        } else {
            $cociente = intdiv($dividendo, $divisor);
            $resto = $dividendo % $divisor;
            $decimal = $dividendo / $divisor;

            echo "<p>División: $dividendo / $divisor </p>";
            echo "<p>Cociente entero: $cociente | Resto: $resto </p>";
            echo "<p class='ok'> Resultado decimal: "
                . number_format($decimal, 2, ",", ".") ."</p>";
        }
        ?>
    </div>
</body>
</html>
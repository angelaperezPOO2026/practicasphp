<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 7</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .caja {
            width: 520px;
            background-color: #FFFFFF;
            border: 2px solid #167D57;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }
        .caja p {margin: 8px 0;}
        .caja a {color: #167D57; font-weight: bold;}
        .titulo {margin-top: 0; color: #167D57;}
    </style>
</head>
<body>
   <div class="caja">
    <?php
    $dia = 15;
    $mes = "Noviembre";
    $anio = 2026;
    $ciudad = "Santander";

    // Con puntos: PHP une todo en un texto y luego lo envía
    echo "Con puntos: " . $dia . " de " . $mes . " de " . $anio 
    . " (" . $ciudad . ")<br>";

    // Con comas: echo envía cada trozo, uno detras de otro
    echo "Con comas: ", $dia, " de ", $mes, " de ", $anio,
         " (", $ciudad, ")<br>";
    ?>
   </div>
</body>
</html>
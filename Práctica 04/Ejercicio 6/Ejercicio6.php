<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo {color: #1F5FAE;}
    </style>
</head>
<body>
    <div class="caja">
        <?php
        $mes= 11;

        echo "<h3 class= 'titulo'>La estación del año</h3>";

        $estacion = match ($mes){
            1, 2, 12 => "Invierno",
            3, 4, 5 => "Primavera",
            6, 7, 8 => "Verano",
            9, 10, 11=> "Otoño",
            default => "Mes no válido"
        };

        $color= match ($estacion){
            "Invierno" => "#1F5FAE",
            "Primavera" => "#167D57",
            "Verano" => "#8A4B1F",
            "Otoño" => "#B3261E",
            default => "#B3261E"
        };

        echo "<p>El mes $mes pertenece a: <strong style= 'color: $color'>$estacion</strong></p>";
        
        ?>
    </div>
</body>
</html>



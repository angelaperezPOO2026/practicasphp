<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Días de la semana</h3>
        <?php
        $dia= 4;

        //Version moderna PHP 8 con match
        $nombreDia= match ($dia) {
            1 => "Lunes",
            2 => "Martes",
            3 => "Miércoles",
            4 => "Jueves",
            5 => "Viernes",
            6 => "Sábado",
            7 => "Domingo",
            default => "Día no válido"
        };

        echo "El día $dia corresponde a <strong>$nombreDia</strong>";
        ?>

    </div>
</body>
</html>


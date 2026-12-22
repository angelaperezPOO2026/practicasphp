<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="caja">
        <?php
        $evento= "Examen de PHP";
        $dia= 3;
        $mes= "Diciembre";
        $anio= 2026;
        $aula= "Aula 3";
        $ciudad= "Santander";

        echo "<p>Evento: ", $evento, "</p>";
        echo "<p>Fecha: ", $dia, " de ", $mes, " de ", $anio, "</p>";
        echo "<p>Lugar: ", $aula, " (", $ciudad, ")</p>";        
        ?>
    </div>
</body>
</html>

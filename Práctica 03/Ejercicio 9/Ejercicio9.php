<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo{color: #1F5FAE;}
    </style>
</head>
<body>
    <div class="caja">
        <?php
        $alumno= "Laura García";
        $modulo= "PHP";
        $nota= 8.5;
        $colorNota= "#167D57";
        $resultado= $nota >=5 ? "Aprobado" : "Suspenso";


        echo "<h3 class='titulo'>Boletín de notas</h3>";
        echo "<p>", $alumno, " ha sacado un <strong style= 'color: $colorNota;'>", $nota, "</strong> en PHP</p>";
        echo "Resultado: ", $resultado;

        ?>
    </div>
</body>
</html>



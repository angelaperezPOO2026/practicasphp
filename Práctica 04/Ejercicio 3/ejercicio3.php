<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .caja {border-color: #1F5FAE;}
        .titulo {color: #1F5FAE;}
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Calificación final</h3>
        <?php
        $asistencia= 90;
        $nota= 7.2;

        echo "Nota: ", $nota, " · Asistencia: ", $asistencia, "%";

        if ($asistencia <80){
            echo "<p class='ko'>Sin derecho a evaluación</p>";
        } else if($nota>=9){
            echo "<p class='ok'>Sobresaliente</p>";
        } else if ($nota >= 7){
            echo "<p class= 'ok'>Notable</p>";
        } else if ($nota >=5){
            echo "<p class= 'aviso'>Aprobado</p>";
        }else{
            echo "<p class= 'ko'>Suspenso</p>";
        }
        ?>
    </div>
</body>
</html>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Resultado del curso</h3>

        <?php
        $asistencias = 75; //porcentaje
        $notaExamen = 8.0;

        if ($asistencias >=80 && $notaExamen >= 5.0){
            echo "<p class='ok'>¡Promociona de curso!</p>";
        }else{
            echo "<p class='ko'>No promociona (requisito no superado) </p>";
        }
        
        ?>
    </div>
</body>
</html>

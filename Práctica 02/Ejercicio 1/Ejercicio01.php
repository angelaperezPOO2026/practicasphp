<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="ficha">
        <?php
        $nombre= "Laura García";
        $edad = 28;
        $estatura = 1.72;
        $matriculado = true;

        echo "<h3>Ficha del Alumno (Copia y Prueba)</h3>";
        echo "Nombre: <strong>$nombre</strong><br>";
        echo "Edad: <strong>$edad</strong> años<br>";
        echo "Estatura: <strong>$estatura</strong> m<br>";
        echo "Estado de matricula: " 
             . ($matriculado ? "Activo en ALPE" : "Baja temporal") 
             . "<br>";
        ?>
    </div>
</body>
</html>
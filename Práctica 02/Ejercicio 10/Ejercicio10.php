<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 10</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="ficha">
        <?php
        define ('NOMBRE_DOCENTE', 'Ramón Abramo');
        define ('CENTRO_FORMACION', 'ALPE Formación');
        const ANIO_CURSO = 2026;

        echo "<h3>Datos del Curso (Copia y Prueba)</h3>";
        echo "<p>Docente: <strong class= 'dato'>"
        . NOMBRE_DOCENTE . "</strong></p>";
        echo "<p>Centro: <strong class= 'dato'>" 
        . CENTRO_FORMACION . "</strong></p>";
        echo "<p>Año del curso: <strong class= 'dato'>" 
        . ANIO_CURSO . "</strong></p>";

        //ANIO_CURSO = 2027; // ¡Error! Una constante no se puede cambiar
        ?>
    </div>
</body>
</html>
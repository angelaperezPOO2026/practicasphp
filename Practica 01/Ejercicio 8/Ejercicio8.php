<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
   <div class="caja">
        <h3 class="titulo">Errores a propósito</h3>

        <p class="aviso">Si algo falla, no pasa nada: ¡es lo que buscamos!</p>

        <div class="desde-php">
        <?php

        // PRIMERA PRUEBA
        // echo "El alumno dijo: "¡Ya funciona!"";

        echo "El alumno dijo: '¡Ya funciona!'<br>";
        echo "El alumno dijo: \"¡Ya funciona!\"<br>";
        echo 'El alumno dijo: "¡Ya funciona"<br>';

        // SEGUNDA PRUEBA
        echo "Esta línea lleva su punto y coma<br>";
        echo "Y esta es la siguiente";

        ?>
        </div>
   </div> 

</body>
</html>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset= "UTF-8">
        <title>Ejercicio 2</title>
        <link rel="stylesheet" href="estilos.css">
    </head>
    <body>

    <div class="caja">
        <h3 class="titulo"> Tarjeta de presentación</h3>

        <p class="desde-html">Esta línea está escrita directamente en HTML</p>

        <div class="desde-php">
            <?php
            // Guardamos el curso en una variable
            $curso= "Programacion Web con PHP";
            echo"Estoy aprendiendo $curso <br>";
            /* print hace casi lo mismo que echo
             * ambos permiten ver el texto que se escribe
             * excepto que echo admite varios valores
             * y print solo almacena la variable 1 */
            print "Y esto lo escribo con print"
            ?>

        </div>

        <h4 class="segunda">Otro bloque de PHP</h4>

        <div class="desde-php">
            <?php
            # Guardamos una nueva variable
            $dias = 3;
            echo "Llevo $dias días picando código";
            ?>
        </div>
    </div>
    </body>
</html>
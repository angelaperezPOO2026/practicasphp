<!DOCTYPE html>
<html lang="es">
    <head>
        <meta-charset="UTF-8">
        <title>Ejercicio 3</title>
        <link rel="stylesheet" href="estilos.css">
        <style>
            .titulo {color: #1F5FAE;}
            .caja {border-color: #1F5FAE;}
        </style>
    </head>
    <body>

        <div class="caja">
            <h3 class="titulo">Mi carnet de alumno</h3>

            <p class="desde-html">Carnet generado con HTML y PHP</p>

            <div class="desde-php">
                <?php
                // Creamos las variables
                $nombre= "Marta";
                $curso= "PHP";

                //Imprimimos el resultado con echo
                echo "Alumno $nombre <br>";

                /* También podemos hacerlo con print
                 * cuyo resultado será igual aunque con 
                 * echo podremos guardar más de una variable
                 */
                 print "Curso: $curso";
                 ?>
            </div>

            <h4 class="segunda">Mis horas</h4>

            <div class="desde-php">
                <?php
                # Introducimos la nueva variable e imprimimos el texto
                $horas= 40;
                echo "Dedicación: $horas horas";
                ?>
            </div>
        </div>
    </body>
</html>
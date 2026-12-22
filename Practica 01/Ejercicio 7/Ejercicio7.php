<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 7</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .caja {
            width: 460px;
            background-color: #FFFFFF;
            border: 2px solid #167D57;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }
        .titulo {margin-top: 0; color: #167D57;}
        .caja p {margin: 8px 0;}
        .desde-php {color: #167D57; font-weight: bold;}
        .aviso {
            background-color: #FFF3CD;
            border-left: 4px solid #E0A800;
            padding: 8px 12px;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Aprender de los errores</h3>

        <p class="aviso">Si algo falla, no pasa nada: ¡es lo que buscamos!</p>

        <div class="desde-php">
            <?php
            // PRUEBA DEL ERROR: quitad las barras del principio para verlo
            //echo "El profesor dijo: "Hola a todos"";

            // CORRECCIÓN 1: alternar las comillas
            echo "El profesor dijo: 'Hola a todos' <br>";

            // CORRECCIÓN 2: escapar las comillas con una barra invertida (\)
            echo "El profesor dijo: \"Hola a todos\" (escapadas) <br>";
            
            // CORRECCIÓN 3: usar comillas simples por fuera
            echo 'El profesor dijo: "Hola a todos"';
            ?>
        </div>
    </div>
</body>
</html>
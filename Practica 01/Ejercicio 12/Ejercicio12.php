<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 12</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo {color: #1F5FAE;}
        .caja {border-color: #1F5FAE;}
    </style>
</head>
<body>

    <div class="caja">
        <h3 class="titulo">Otra ficha de servidor</h3>

        <div class="ficha">
            <?php
            $version = PHP_VERSION;
            $familia= PHP_OS_FAMILY;
            $zona= date_default_timezone_get();
            $tiempo= ini_get('max_execution_time');
            $juego= ini_get('default_charset');

            echo "<p>Version: <strong>{$version}</strong></p>";
            echo "<p>Familia: <strong>{$familia}</strong></p>";
            echo "<p>Zona horaria: <strong>{$zona}</strong></p>";
            echo "<p>Tiempo máximo: <strong>{$tiempo} s</strong></p>";
            echo "<p>Codificación: <strong>{$juego}</strong></p>";
            ?>
        </div>
    </div>
  
</body>
</html>
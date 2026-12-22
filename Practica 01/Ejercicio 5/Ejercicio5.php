<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 5</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .caja {
            width: 460px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }
        .titulo {margin-top: 0; color: #1F5FAE;}
        .caja p {margin: 8px 0;}
        .desde-php {color: #167D57; font-weight: bold;}
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Mi mascota</h3>
       
        <div class="desde-php">
            <?php
            $mascota= "gato";
            $sonido="miau";

            echo "Mi mascota es un $mascota y hace $sonido <br>";

            echo 'Mi mascota es un $mascota y hace $sonido <br>';

            echo "El gato dijo: 'miau'<br>";

            echo 'Mi libro es "Platero y yo"<br>';

            $color= "#C2420C";
            echo "<span style='color: $color'>Este gato es naranja</span>";

            ?>
        </div>
    </div>
</body>
</html>

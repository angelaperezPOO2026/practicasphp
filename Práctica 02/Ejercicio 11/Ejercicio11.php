<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 11</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .ficha {
            width: 400px;
            background-color: #FFFFFF;
            border: 2px solid #1F4FAE;
            border-radius: 8px;
            padding: 24px;
        }
        .ficha h3 {margin-top: 0; color: #1F4FAE;}
        .ficha p {margin: 6px 0;}
        .dato {color: #1F4FAE;}
    </style>
    </head>
    <body>
        <div class="ficha">
            <?php
            define("NOMBRE_TIENDA", "TecnoPlaza");
            define("CIUDAD", "Santander");
            const IVA= 21;

            $precioBase= 100;
            $total= $precioBase * (1 + IVA / 100);
            
            echo "<h3>Mi Tienda (Guiado)</h3>";
            echo "<p>Tienda: <strong class= 'dato'>"
             . NOMBRE_TIENDA . "</strong></p>";
            echo "<p>Ciudad: <strong class= 'dato'>"
             . CIUDAD . "</strong></p>";
            echo "<p>IVA aplicado: <strong class= 'dato'>"
             . IVA . " %</strong></p>";
            echo "<p>Precio base: <strong class= 'dato'>"
             . $precioBase . " €</strong></p>";
            echo "<p>Precio con IVA: <strong class= 'dato'>"
             . number_format($total, 2, ",", ".") . " €</strong></p>";


            ?>
        </div>
    </body>
</html>
    
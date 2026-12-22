<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .caja {
            width: 480px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }
        .caja p {margin: 8px 0;}
        .titulo {margin-top: 0; color: #1F5FAE;}
        .ok, .aviso, .ko {
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: bold;
        }
        .ok {
            color: #167D57;
            background-color: #E8F5EE;
            border-left: 5px solid #167D57;
        }
        .ko {
            color: #B3261E;
            background-color: #FDECEA;
            border-left: 5px solid #B3261E;
        }
        .aviso {
            color: #8A5A00;
            background-color: #FFF4D6;
            border-left: 5px solid #B23A00;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Descuento de matrícula</h3>
        <?php
        $antiguoAlumno= true;
        $edad= 23;

        if ($antiguoAlumno == true && $edad<25) {
            echo "<p class='ok'>Descuento del 30% en la matricula </p>";
        } else if ($antiguoAlumno==true || $edad<25){
            echo "<p class='aviso'>Descuento del 15% en la matricula </p>";
        } else {
            echo "<p class='ko'>Matrícula a precio normal</p>";
        }  
        ?>
    </div>
</body>
</html>

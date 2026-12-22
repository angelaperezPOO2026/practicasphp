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
            width: 480px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }
        .caja p {margin: 8px 0;}
        .titulo {margin-top: 0; color: #1F5FAE;}
        .ok, .ko, .aviso {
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
            border-left: 5px solid #B26A00;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Precio del billete</h3>
        <?php
        $tipo= "estudiante";

        switch ($tipo){
            case "estudiante":
                $precio = 0.5;
                break;
            case "jubilado":
                $precio = 0.50;
                break;
            case "niño":
                $precio = 0;
                break;
            default:
                $precio = 1.20;
        }

        echo "<p>Viajero: <strong> $tipo </strong></p>";
        echo "<p class= 'ok'>Precio del billete: $precio €</p>"; 
        ?>
    </div>
</body>
</html>



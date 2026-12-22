<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
   <title>Ejercicio 6</title>
   <link rel="stylesheet" href="estilos.css">
   <style>
    .titulo{color: #1F5FAE;}
    .caja {border-color: #1F5FAE;}
   </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Frases con comillas</h3>

        <div class="desde-php">
            <?php
            $tema= "comillas";
            $color= "#1F5FAE";
                echo "Hoy toca aprender sobre las $tema <br>";
                echo 'Hoy toca aprender sobre las $tema <br>';
                echo "Mi frase: 'Programar es resolver problemas'<br>";
                echo 'Mi libro: "Código limpio" <br>';
                echo "<span style= 'color: $color'>Esta línea sale en azul</span>";
            ?>
        </div>
    </div>
</body>
</html>
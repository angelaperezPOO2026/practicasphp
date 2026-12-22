<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo {color: #1F5FAE;}
        .caja {border-color: #1F5FAE;}
    </style>
</head>
<body>

    <div class="caja">
        <h3 class="titulo">Mi madre dice...</h3>

        <p class="aviso">Si algo falla, no pasa nada: ¡es lo que buscamos!</p>

        <div class="desde-php">
        <?php
        // Prueba
        // echo "Mi madre dice: "Estudia PHP"";

        // ARREGLO 1
        echo "Mi madre dice: 'Estudia PHP'<br>";

        // ARREGLO 2
        echo "Mi madre dice: \"Estudia PHP\"<br>";
        
        // ARREGLO 3
        echo 'Mi madre dice: "Estudia PHP"';
        ?>
        </div>
    </div> 
</body>
</html>
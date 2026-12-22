<?php
$tipo="error";
$ancho= 300;
$titulo= "Error de conexión";
$texto= "No hemos podido conectar con el servidor. Inténtalo de nuevo";
$codigo= 503;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }
        .tarjeta {
            border: 2px solid;
            border-radius: 4px;
            padding: 20px;
            font-family: sans-serif;
        }
        .tarjeta h4{margin-top: 0;}
        .aviso {background-color: #FFF4D6; border-color: #B26A00;}
        .aviso h4 {color: #B26A00;}
        .error {background-color: #FDECEA; border-color: #C0392B;}
        .error h4 {color: #C0392B;}
        .ok {background-color: #E8F5EE; border-color: #167D57;} 
        .ok h4 {color: #167D57;}
    </style>
</head>
<body>
    <div class="tarjeta <?= $tipo ?>" style="width: <?= $ancho ?> px;">
        <h4><?= $titulo ?></h4>
        <p><?= $texto ?></p>
        <small>Código de error: <?= $codigo ?></small>
    </div>
</body>
</html>
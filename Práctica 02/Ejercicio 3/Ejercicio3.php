<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .ficha {border: 2px solid #C4620A;}
        .ficha h3 {color: #C4620A;}
    </style>
</head>
<body>
    <div class="ficha">
        <?php
    $titulo= "El Señor de los Anillos";
    $año= 2001;
    $nota= 8.8;
    $estado= false;

    echo "<h3>Ficha de Película</h3>";
    echo "Título: <strong> $titulo </strong><br>";
    echo "Año: <strong> $año </strong><br>";
    echo "Nota: <strong> $nota </strong> sobre 10 <br>";
    echo "Estado: "
         . ($estado ? "Vista" : "Pendiente de ver")
         . "<br>";
        ?>
    </div>
</body>
</html>
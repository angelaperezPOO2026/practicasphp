<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .caja a {color: #C4620A}
    </style>
</head>
<body>
    <div class="caja">
        <?php
        echo '<p>Aprobados: "El 90% de la clase supera la práctica"</p>';
        echo "<p>Dijo el profe: 'Quien no se equivoca, no aprende'</p>";
        echo '<p>Texto con apóstrofo: Don\'t panic</p>';

        $web= "https://developer.mozilla.org/es/";
        echo "Consulta la documentacion en "
         . "<a href=\"$web\"target=\"_blank\">MDN Web Docs</a>";
        ?>
    </div>
</body>
</html>

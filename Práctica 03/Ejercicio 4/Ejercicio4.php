<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="caja">
        <?php
        // Titular con comillas dobles dentro: comillas simples por fuera
        echo '<p>El diario publicó: "Gran éxito de la convocatoria"</p>';

        // Cita con comillas simples dentro: comillas dobles por fuera
        echo "<p>Sócrates decía: 'Solo sé que no sé nada'</p>";

        // Enlace: comillas dobles escapadas con la barra invertida
        $url = "https://alpeformacion.es";
        echo "<p>Visita la web oficial: "
        . "<a href=\"$url\"target=\"_blank\">ALPE Formación</a></p>";
        ?>
    </div>
</body>
</html>

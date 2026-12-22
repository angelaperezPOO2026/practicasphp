<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibir por GET</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Datos recibidos por GET</h3>
        <p class="resultado">
            <?php
            // $_GET guarda lo que viaja en la URL
            $nombre = htmlspecialchars($_GET['nombre']);
            echo "Hola, <strong>$nombre</strong>";
            ?>

        </p>
        <p class="resultado">
            <?php
            $edad = htmlspecialchars($_GET["edad"]);
            echo "Tienes $edad años";
            ?>
        </p>
        <p class="aviso">Los datos han viajado por la dirección (la URL).</p>
    </div>
</body>
</html>
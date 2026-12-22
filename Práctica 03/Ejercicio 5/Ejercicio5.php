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
        .caja a {color:#1F5FAE; font-weight:bold;}
        .titulo {margin-top: 0; color: #1F5FAE;}
    </style>
</head>
<body>
    <div class="caja">
        <?php
        echo '<p>El cartel decía: "Prohibido el paso"</p>';
        echo "<p>Mi frase favorita: 'Aprender haciendo'</p>";
        echo '<p>La frase en francés: C\'est la vie</p>';

        $web= "https://www.php.net";
        echo "<p>Manual oficial: "
        . "<a href=\"$web\"target=\"_blank\">php.net</a>"

        ?>
    </div>
</body>
</html>
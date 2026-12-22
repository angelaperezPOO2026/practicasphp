<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 12</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .multa {color: #C0392B; font-size: 1.15em;}
    </style>
</head>
<body>
    <div class="ficha">
        <?php
        define("BIBLIOTECA", "Biblioteca Municipal");
        const DIAS_DE_PRESTAMO = 15;
        const MULTA_POR_DIA = 0.50;
        $diasRetraso = 4;
        $multaTotal = $diasRetraso * MULTA_POR_DIA;

        echo "<h3>Préstamos de Libros</h3>";
        echo "<p>Biblioteca: <strong class= 'dato'>"
        . BIBLIOTECA . "</strong></p>";
        echo "<p>Días de préstamo: <strong class= 'dato'>"
        . DIAS_DE_PRESTAMO . "</strong></p>";
        echo "<p>Multa por día de retraso: <strong class= 'dato'>"
        . number_format(MULTA_POR_DIA, 2, ",", ".") . " €</strong></p>";
        echo "<p>Días de retraso: <strong class= 'dato'>"
        . $diasRetraso . "</strong></p>";
        echo "<p>Multa total: <strong class= 'dato multa'>"
        . number_format($multaTotal, 2, ",", ".") . " €</strong></p>";
        ?>
    </div>
</body>
</html>

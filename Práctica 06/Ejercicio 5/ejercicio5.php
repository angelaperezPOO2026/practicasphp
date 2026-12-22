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
            width: 460px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }
        .titulo {margin-top: 0; color: #1F5FAE;}
        .caja p {margin: 8px 0;}
        .ok, .error {padding: 8px 12px; border-radius: 4px; font-weight: bold;}
        .ok {color: #167D57; background-color: #E8F5EE; border-left: 4px solid #167D57;}
        .error {color: #991B1B; background-color: #FEF2F2; border-left: 4px solid #DC2626;}
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Reparto equitativo</h3>
        <?php
            $euros = 100;
            $personas = 7;

            if ($personas <= 0){
                echo "<p class='error'> Error: tiene que haber al menos una persona </p>";
            }else{
                $cadaUno = intdiv($euros, $personas);
                $sobran = $euros % $personas;
                $exacto = $euros / $personas;

                echo "<p>Reparto de $euros € entre $personas personas <br></p>";
                echo "<p>A cada uno: $cadaUno € y sobran $sobran € <br></p>";
                echo "<p class='ok'>El reparto exacto es de " . number_format($exacto, 2, ',', '.') . " €</p>";
               

            }
        ?>
    </div>
</body>
</html>
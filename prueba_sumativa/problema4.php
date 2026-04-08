<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Orden de Precedencia</title>

    <style>
        body {
            font-family: Arial;
            background-color: #920e0e;
            text-align: center;
        }

        .box {
            margin-top: 50px;
            background: white;
            padding: 20px;
            display: inline-block;
            border-radius: 10px;
        }

        .res {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Orden de Precedencia</h2>

    <?php
    $resultado = 2 + 3 * 4;
    echo "<p>2 + 3 * 4</p>";
    echo "<p>Primero 3 * 4 = 12, luego 2 + 12</p>";
    echo "<p class='res'>Resultado = $resultado</p>";

    echo "<hr>";

    $resultado2 = (2 + 3) * 4;
    echo "<p>(2 + 3) * 4</p>";
    echo "<p>Primero 2 + 3 = 5, luego 5 * 4</p>";
    echo "<p class='res'>Resultado = $resultado2</p>";
    ?>
</div>

</body>
</html>
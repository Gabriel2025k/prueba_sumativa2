<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Multiplicación en PHP</title>

    <style>
        /* Estilos básicos para centrar el formulario */
        body {
            font-family: Arial;
            text-align: center;
            background-color: #0e7a2e;
        }

        .container {
            margin-top: 50px;
            background: white;
            padding: 20px;
            display: inline-block;
            border-radius: 10px;
        }

        input, button {
            margin: 10px;
            padding: 8px;
        }

    </style>
</head>
<body>

<div class="container">
    <h2>MULTIPLICACIÓN</h2>

    <form method="POST">
        <input type="number" name="num1" placeholder="Número 1" required>
        <input type="number" name="num2" placeholder="Número 2" required>
        <br>
        <button type="submit">Multiplicar</button>
    </form>

    <?php
    // Verifica si el formulario fue enviado
    if (isset($_POST["num1"]) && isset($_POST["num2"])) {

        // Asignación de variables
        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];

        // Multiplicación
        $resultado = $num1 * $num2;

        // Salida
        echo "<h3>Resultado: $resultado</h3>";
    }
    ?>
</div>

</body>
</html>
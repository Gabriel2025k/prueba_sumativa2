<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Suma en PHP</title>

    <style>
        /* Estilos básicos para centrar el formulario */
        body {
            font-family: Arial;
            text-align: center;
            background-color: #b61a1a;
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
    <h2>SUMA DE DOS NÚMEROS</h2>

    <!-- Formulario que envía los datos por método POST -->
    <form method="POST">
        <input type="number" name="num1" placeholder="Número 1" required>
        <input type="number" name="num2" placeholder="Número 2" required>
        <br>
        <button type="submit">Sumar</button>
    </form>

    <?php
    // Verifica si se enviaron datos del formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Captura los valores ingresados
        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];

        // Realiza la operación
        $resultado = $num1 + $num2;

        // Muestra el resultado
        echo "<h3>Resultado: $resultado</h3>";
    }
    ?>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resta en PHP</title>

    <style>
         /* Estilos básicos para centrar el formulario */
        body {
            font-family: Arial;
            text-align: center;
            background-color: #ce1a89;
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
    <h2>RESTA DE DOS NÚMEROS</h2>

    <form method="POST">
        <input type="number" name="num1" required>
        <input type="number" name="num2" required>
        <br>
        <button type="submit">Restar</button>
    </form>

    <?php
    // Validación de envío
    if ($_POST) {

        // Obtener datos
        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];

        // Operación de resta
        $resultado = $num1 - $num2;

        // Mostrar resultado
        echo "<h3>Resultado: $resultado</h3>";
    }
    ?>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        body
        {
            background-color: rgb(8, 58, 255);
        }

        label, input
        {
            background-color: rgb(45, 218, 178);
            color: rgb(37, 121, 163);
            font-size: 20px;
        }
        .title
        {
            background-color: rgb(17, 108, 173);
            border: 5px solid blue;
            border-radius: 10px;
            color: white;

            text-align: center;
        }
    </style>

</head>
<body>
    <h1 class = "title">Calcular Tipo de Triângulo</h1>

    <form action = "Controle_Triangulo.php" method = "get">
        <label value = "Lado1"><input type = "text" name = "Lado1" placeholder = "Lado 1"><br>
        <label value = "Lado2"><input type = "text" name = "Lado2" placeholder = "Lado 2"><br>
        <label value = "Lado3"><input type = "text" name = "Lado3" placeholder = "Lado 3"><br>
        <input type = "submit" value = "Enviar Lados">
    </form>

    <?php
        if (isset($_GET['Erro']))
        {
            $Erro = $_GET['Erro'];
            echo "<br>$Erro";
        }
        else if (isset($_GET['Tipo']))
        {
            $Tipo = $_GET['Tipo'];
            echo "<h2>Tipo de triângulo: $Tipo";
        }
    ?>
</body>
</html>
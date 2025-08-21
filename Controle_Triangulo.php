<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        require_once "Triangulo.php";
        $Triangulo = new Triangulo ();

        if ((isset($_GET['Lado1'])) && (isset($_GET['Lado2'])) && (isset($_GET['Lado3'])))
        {
            $Lado1 = $_GET['Lado1'];
            $Lado2 = $_GET['Lado2'];
            $Lado3 = $_GET['Lado3'];

            if (($Lado1 > 0) && ($Lado2 > 0) && ($Lado3 > 0))
            {
                $Triangulo->setLados ($Lado1, $Lado2, $Lado3);
                $Tipo = $Triangulo->identificar_Tipo();

                $dados = "?Tipo=$Tipo";
                header ("Location: Calcular_Triangulo.php$dados");
                exit();
            }
            else
            {
                $dados = "?Erro=Todos%20Os%20Lados%20devem%20ter%20Valores%20Positivos";
                header ("Location: Calcular_Triangulo.php$dados");
                exit();
            }
        }
        else
        {
            $dados = "?Erro=Todos%20Os%20Campos%20devem%20ser%20Preenchidos";
            header ("Location: Calcular_Triangulo.php$dados");
            exit();
        }
    ?>
</body>
</html>
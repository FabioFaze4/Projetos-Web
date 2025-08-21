<?php
    class Triangulo 
    {
        private $Lado1;
        private $Lado2;
        private $Lado3;

        function setLados ($Novo_Lado1, $Novo_Lado2, $Novo_Lado3)
        {
            $this->Lado1 = $Novo_Lado1;
            $this->Lado2 = $Novo_Lado2;
            $this->Lado3 = $Novo_Lado3;
        }

        function getLado1 ()
        {
            return $this->Lado1;
        }
        function getLado2 ()
        {
            return $this->Lado2;
        }
        function getLado3 ()
        {
            return $this->Lado3;
        }

        function identificar_Tipo ()
        {
            $Lado1 = $this->getLado1();
            $Lado2 = $this->getLado2();
            $Lado3 = $this->getLado3();

            if (($Lado1 === $Lado2) && ($Lado2 === $Lado3) && ($Lado3 == $Lado1))
            {
                return "Equilátero";
            }
            else if (($Lado1 === $Lado2) || ($Lado2 === $Lado3) || ($Lado3 === $Lado1))
            {
                return "Isósceles";
            }
            else
            {
                return "Escaleno";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
	<?php
/*2. Realiza un script que, dados cuatro números aleatorios almacenados en otras tantas
variables, indique cuál es el mayor y cuál es el menor. Además, el resultado debe
mostrar  si  el  número  obtenido  es  par  o   impar.
Pista:  función  rand()*/

	//Opción 1.
	$num1 = rand(1,100);
	echo "Número 1: $num1 <br>";
	$num2 = rand(1,100);
	echo "Número 2: $num2 <br>";
	$num3 = rand(1,100);
	echo "Número 3: $num3 <br>";
	$num4 = rand(1,100);
	echo "Número 4: $num4 <br><br>";

	if(($num1 > $num2) && ($num1 > $num3) && ($num1 > $num4)){
		$mayor = $num1;
	}
	elseif(($num2 > $num1) && ($num2 > $num3) && ($num2 > $num4)){
		$mayor = $num2;
	}
	elseif(($num3 > $num2) && ($num3 > $num1) && ($num3 > $num4)){
		$mayor = $num3;
	}
	else{
		$mayor = $num4;
	}

	if(($num1 < $num2) && ($num1 < $num3) && ($num1 < $num4)){
		$menor = $num1;
	}
	elseif(($num2 < $num1) && ($num2 < $num3) && ($num2 < $num4)){
		$menor = $num2;
	}
	elseif(($num3 < $num2) && ($num3 < $num1) && ($num3 < $num4)){
		$menor = $num3;
	}
	else{
		$menor = $num4;
	}

	echo "El Mayor es: $mayor";

	if($mayor%2==0){
		echo " => $mayor es Par";
	}else{
		echo " => $mayor es Impar";
	}
	echo "<br>";

	echo "El Menor es: $menor";

	if($menor%2==0){
		echo " => $menor es Par";
	}else{
		echo " => $menor es Impar";
	}

echo "<br><br>";

	//Opción Profesor.
	//Generacion de numeros entre 0-100
	$num1=rand(0,100);
	$num2=rand(0,100);
	$num3=rand(0,100);
	$num4=rand(0,100);

	echo "Los numeros generados son: num1= ".$num1."; num2= ".$num2."; num3= ".$num3."; num4= ".$num4."<br/>";

    //Cálculo del mayor
    if ($num1 >= $num2 && $num1 >= $num3 && $num1 >= $num4)
    {
        $mayor = $num1;
    }
    else
    {
        if ($num2 >= $num1 && $num2 >= $num3 && $num2 >= $num4)
        {
            $mayor = $num2;
        }
        else
        {
                if ($num3 >= $num1 && $num3 >= $num2 && $num3 >= $num4)
                {
                    $mayor = $num3;
                }
                else $mayor = $num4;
        }
    }

    //Cálculo del menor
    if ($num1 <= $num2 && $num1 <= $num3 && $num1 <= $num4)
    {
        $menor = $num1;
    }
    else
    {
        if ($num2 <= $num1 && $num2 <= $num3 && $num2 <= $num4)
        {
            $menor = $num2;
        }
        else
        {
                if ($num3 <= $num1 && $num3 <= $num2 && $num3 <= $num4)
                {
                    $menor = $num3;
                }
                else $menor = $num4;
        }
    }

    // Mostar resultados
    echo "El mayor numero es: ".$mayor."<br/>";
    echo "El menor numero es: ".$menor;


?>
</body>
</html>
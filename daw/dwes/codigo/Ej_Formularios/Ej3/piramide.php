
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Ejercicio 3</title>
</head>
<body>


	<?php

	//Obtenemos mediante $_GET lo que el usuario metió en el formulario.
	$num = $_GET["numero"];

	//Bucle bidimensional para imprimir la primera parte.
	//Cada vuelta va a imprimir $j tantas veces como valga $i.
	//Irá desde 1 hasta el valor de $num.
	for( $i = 1; $i <=$num; $i ++){
		
		for($j = 1 ; $j <= $i; $j ++){
			echo $j;
		}
		echo "<br>";
	}

	//Bucle bidimensional para imprimir la segunda parte.
	//Irá desde $num - 1 hasta 1.
	for( $i = $num-1; $i >=1; $i --){
		
		for($j = 1; $j <= $i; $j++){
			echo $j;
		}
		echo "<br>";
	}

	?>




	
</body>
</html>
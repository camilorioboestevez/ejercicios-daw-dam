<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
	<?php
	/*2. Escribe una función que devuelva la suma de los dígitos de un número. 
	Nota: utilizar las funciones strlen y acceso a los elementos del número $num[$i].*/
		
		$numero = 123;

		$numero = String($numero);

		$longitud = strlen($numero);

		$suma = 0;

		for($i=0; $i<=$longitud; $i++){

			$suma += $numero[$i];
		}

		echo $suma;


	?>
</body>
</html>
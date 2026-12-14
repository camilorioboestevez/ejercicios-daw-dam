<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Ej 1 Devuelve la cadena al revés.</title>
</head>
<body>
	<?php
	/*1. Escribe una función que reciba una cadena y la devuelva al revés.*/
	
	function delreves($cadena){

		$longitud = strlen($cadena);

		for($i=0; $i < $longitud; $i++){

			$cadena_reves = $cadena[$i] . $cadena_reves;
		}
		return $cadena_reves;
	}

	$cadena1 = "aeiou";

	$alreves = delreves($cadena1);

	echo "$cadena1 al reves es $alreves";

	//La función strrev hace lo mismo.

	?>
</body>
</html>
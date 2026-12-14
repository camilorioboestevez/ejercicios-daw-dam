<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Ej 5 devuelve un array asociativo con el numero de veces que se repite la vocal</title>
</head>
<body>
	<?php
	/*6. Crea un programa en PHP que reciba, mediante un formulario, un texto y devuelva solo la primera frase (hasta que encuentra un punto o llega al final, lo que suceda primero).*/
	
	$text = $_POST["texto"];

	//strpos($cadena, $subcadena[, $inicio])	Devuelve la posición de $subcadena dentro de $cadena (a partir de $inicio, si está presente). FALSE, si no se encuentra.
	//
	//substr($cadena, $inicio[, $largo])	Devuelve una subcadena de una cadena, desde la posición $inicio y con la longitud $largo si está presente (si no, hasta el final)

	$posicion = strpos($text, ".");

	$frase = substr($text, 0, $posicion);

	echo "La primera frase es: $frase";
	


/*

	$longitud = strlen($text);
	$copiar = true;
	
	for($i = 0; $i < $longitud; $i++){
		if($text[$i] == "."){
			$copiar = false;
		}
		if($copiar){
			$salida .= $text[$i];
		}
	}

	echo "La primera frase es: $salida";
*/
	?>
</body>
</html>
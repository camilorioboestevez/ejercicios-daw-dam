<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Ej 4 cuenta cuantas veces aparece cada vocal.</title>
</head>
<body>
	<?php
	/*4. Realiza un programa en PHP que dado un texto, cuente qué cantidad hay de cada vocal en dicho texto y lo muestre por pantalla.*/
	
	function cuentaletra($cadena){

		$longitud = strlen($cadena);
		$conta = 0;
		$conte = 0;
		$conti = 0;
		$conto = 0;
		$contu = 0;

		$cadena_mayus = strtoupper($cadena);

		for($i=0; $i < $longitud; $i++){

			$caracter = $cadena_mayus[$i];

			if($caracter == "A"){

				$conta ++;
			}
			else if($caracter == "E"){

				$conte++;
			}
			else if($caracter == "I"){

				$conti++;
			}
			else if($caracter == "O"){

				$conto++;
			}
			else if($caracter == "U"){

				$contu++;
			}
		}
		$devuelve = "A se repite $conta veces<br>E se repite $conte veces<br>I se repite $conti veces<br>O se repite $conto veces<br>U se repite $contu veces";
		return $devuelve;
	}

	$cadena1 = "hola que tal estas como te va";
	

	$serepite = cuentaletra($cadena1);

	echo $serepite;

	?>
</body>
</html>
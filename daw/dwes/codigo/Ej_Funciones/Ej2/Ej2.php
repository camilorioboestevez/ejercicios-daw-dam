<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
	<?php
	/*1. Escribe una función que replique el operador %.*/
	
		function porcentaje($dividendo,$divisor){

			$resultado = floor($dividendo / $divisor);

			// También se puede hacer con (int)($dividendo / $divisor)

			$resto = $dividendo - ($divisor * $resultado);

			return $resto;
		}
		
		$modulo = porcentaje(6,3);

		echo "El Módulo es $modulo";

		//REVISAR PORQUE NO FUNCIONA. PONER $COCIENTE = DIVIDENDO-(DIVISOR*COCIENTE)

	?>
</body>
</html>
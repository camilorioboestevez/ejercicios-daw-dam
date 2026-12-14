<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Arrays Ej1</title>
</head>
<body>
<?php
/*1. Crea una función en PHP que genere un array con 1000 números aleatorios entre 1 y 10.*/
	
	function aleatorios(){

		for($i=0; $i<1000; $i++){

			$num[$i] = rand(1,10);

			echo "$num[$i] ";
		}
	}

	aleatorios();

?>
</body>
</html>
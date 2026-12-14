<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
<?php
/*1. Realiza un script que indique si una palabra almacenada en una variable es
palíndroma  o   no.
Pista:  función  strrev()*/

	$palabra1 = "reconocer";

	$palin = strrev($palabra1);
	
	if($palabra1 == $palin){
		
		echo $palabra1 . " es un palíndromo";
	
	}else{
		
		echo $palabra1 . " no es un palíndromo";
	
	}
	
?>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Funciones</title>
</head>
<body>
<?php
/*6. Escribe un script PHP que cuente el número de líneas en el fichero PHP actual.
PISTA: almacena el nombre del fichero y  busca una función que cuente el número
de líneas en un fichero.*/
	
	$nom_fichero = "./Ej6.php";

	$lineas = count(file($nom_fichero));

	echo $lineas;

	//Otra forma:
	echo "<br>";

	echo count(file(__FILE__));

?>
</body>
</html>
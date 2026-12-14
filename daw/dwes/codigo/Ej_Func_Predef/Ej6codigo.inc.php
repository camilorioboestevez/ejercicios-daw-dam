<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Funciones</title>
</head>
<body>
&lt;?php
	
	$nom_fichero = "./Ejercicio6.php";

	$lineas = count(file($nom_fichero));

	echo "Numero de lineas: $lineas";

	//Otra forma:
	echo "<br>";

	echo count(file(__FILE__));

?&gt;
</body>
</html>
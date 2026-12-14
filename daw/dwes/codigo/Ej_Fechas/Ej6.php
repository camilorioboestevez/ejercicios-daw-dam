<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*6. Escribe un script PHP para obtener la última fecha de modificación de un fichero
como se muestra en el ejemplo.
PISTA: obtener nombre del fichero, obtener fecha de modificación e  imprimir usando la función date​ .
EJEMPLO: Última modificación: Wednesday, 18th October, 2017, 11:15am*/

	
	//Opción 1:
	$fichero = "Ejercicio1.php";

	echo "Última modificación: " . date('l\, jS F\, o\, h:sa', filemtime($fichero));

	echo "<br>";

	//Opción 2. Del fichero actual.
	echo "Última modificación: " . date('l\, jS F\, o\, h:sa', filemtime(__FILE__));
?>
</body>
</html>
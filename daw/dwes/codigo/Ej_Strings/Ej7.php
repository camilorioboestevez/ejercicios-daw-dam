<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Ej 5 devuelve un array asociativo con el numero de veces que se repite la vocal</title>
</head>
<body>
	<?php
	/*7. Crea un programa que sustituya cada ocurrencia de la subcadena "ko" y la reemplace por "no".*/

//str_replace($txtBuscar, $txtRemplazar, $cadena[, $numero])	Cambia las ocurrencias de $txtBuscar en $cadena por $txtRemplazar (si se indica $numero, solo lo hace ese número de veces)


	$cadena = "konozko un cako que es kolega";


	$salida = str_replace("ko", "no", $cadena);

	echo "La cadena corregida es: $salida";

	?>
</body>
</html>
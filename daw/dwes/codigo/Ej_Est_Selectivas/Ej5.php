<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
<?php
/*5. Escribe un script PHP para determinar si la página actual se llama desde 'https' o 'http'.  Utiliza  un  operador  condicional  ternario.*/

		//Opción 1.
		
		$salida = isset($_SERVER['HTTPS']) ? "Dirección https": "Dirección http";
		echo $salida;

echo "<br>";

		//Opción 2.

		$url = (isset($_SERVER['HTTPS']) ? "https" : "http");
		echo "La página actual es $url";
	
?>
</body>
</html>
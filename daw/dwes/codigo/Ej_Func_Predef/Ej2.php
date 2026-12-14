<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Funciones</title>
</head>
<body>
<?php
/*2. Escribe​ un script PHP que muestre la IP del cliente, la IP del servidor y  el nombre del fichero que se está visualizando (xxxxx.php)*/
	
echo "IP del cliente: ";
	echo $_SERVER["REMOTE_ADDR"] . "<br>";

echo "IP del servidor: ";
	echo $_SERVER["SERVER_ADDR"] . "<br>";

echo "Nombre del fichero: ";
	echo $_SERVER["PHP_SELF"];

?>
</body>
</html>
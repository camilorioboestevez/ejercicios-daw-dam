<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Funciones</title>
</head>
<body>
<?php
/*3. Escribe un script PHP que, dada la dirección de la propia página en el navegador,
muestre de forma separada:
a. Protocolo
b. Nombre del host
c. Path de la página en el servidor*/
	
	$dire = 'http://localhost/proyecto/index.php';

	echo parse_url($dire,PHP_URL_SCHEME) . "<br>";
	echo parse_url($dire,PHP_URL_HOST) . "<br>";
	echo parse_url($dire,PHP_URL_PATH) . "<br>";

?>
</body>
</html>
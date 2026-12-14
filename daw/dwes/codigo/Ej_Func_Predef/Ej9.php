<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Funciones</title>
</head>
<body>
<?php
/*9. Escribe un programa PHP que muestre la URL introducida completamente
EJEMPLO: http://localhost/prueba.php*/
	
	$url = "http:/" . $_SERVER['REQUEST_URI'];

	echo $url;
?>
</body>
</html>
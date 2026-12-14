<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*5. Escribe un script PHP para obtener la hora actual en Los Angeles con el formato que
se muestra en el ejemplo.
EJEMPLO: 07/11/2017 12:52:31 am*/

	date_default_timezone_set('America/Los_Angeles');
	
	echo date('j/n/Y g:i:s a');
?>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*1. Escribe un programa PHP para convertir una fecha (cadena) a  timestamp.
EJEMPLO: “2017-10-12” ⇒  1507759200*/
	
	$fecha = strtotime("now");
	echo $fecha;
?>
</body>
</html>
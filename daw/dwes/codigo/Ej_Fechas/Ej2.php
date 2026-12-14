<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*2. Escribe un programa PHP que muestre la hora, espere 3  segundos y  vuelva a
mostrar la hora.
RESULTADO: 11:28:00
11:28:03*/
	
	echo date('h:i:s') . "<br>";
	sleep(3);
	echo date('h:i:s') . "<br>";
?>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*4. Escribe un script PHP qe obtenga la fecha actual como se muestra en el ejemplo:
EJEMPLO: Friday the 13th*/

	//Opción 1:
	echo date('l') . " the " . date('jS');

	echo "<br>";

	//Opción 2:
	echo date('l \t\h\e jS');
?>
</body>
</html>
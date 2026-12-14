<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Funciones</title>
</head>
<body>
<?php
/*10. Escribe un script PHP que muestre el propietario del script en ejecución
EJEMPLO: Propietario del script actual: ifpereira*/
	
	//Usando get_current_user()
	echo get_current_user();

	//Usando fileowner
	echo "<br>";

	$owner = fileowner(__FILE__);

	$info = posix_getpwuid($owner);

	echo $info["name"];
?>
</body>
</html>
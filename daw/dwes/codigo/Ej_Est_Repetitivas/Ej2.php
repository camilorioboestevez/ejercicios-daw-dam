<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
	<?php
	/*    2. Escritura de los 100 primeros números múltiplos de 3.*/

	$i = 3;	
	$cont = 0;
	
	while($cont <= 100){
		echo $i . ", ";
		$i += 3;
		$cont++;
	}
	
	?>
</body>
</html>
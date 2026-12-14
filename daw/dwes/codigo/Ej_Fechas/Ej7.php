<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*7. Escribe un script que muestre una cuenta atrás hasta el próximo cumpleaños de una persona.
NOTA: puedes introducir la fecha del próximo cumpleaños manualmente (mktime,
strtotime)*/

	//Opción 1. Con Objetos.
	$datetime1 = date_create(date());
	$datetime2 = date_create('2018-11-13');
	$interval = date_diff($datetime1, $datetime2);
	echo $interval->format('%a días');

	echo "<br>";

	//Opción 2.
	$date1 = strtotime("now");
	$date2 = strtotime("2018/11/13");
	$diff = ($date2-$date1);
    
    $diff = $diff / 86400;    

    $diff = floor($diff);     
	
	echo "$diff días";
	
?>
</body>
</html>
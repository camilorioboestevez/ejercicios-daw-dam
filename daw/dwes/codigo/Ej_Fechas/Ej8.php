<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*8. Escribe un script PHP que calcule la diferencia entre dos días.
NOTA: Puedes considerar meses de 30 días para calcular meses y días de
diferencia.
EJEMPLO: 31 años, 10 meses, 11 días*/

		$fecha1 = new DateTime('1980-11-13');
		$fecha2 = new DateTime('2017-10-23');
		$diferencia = $fecha1->diff($fecha2);
		echo $diferencia->format('Pasaron %y años, %m meses, %d dias.');
	
?>
</body>
</html>
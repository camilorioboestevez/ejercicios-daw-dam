<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*3. Escribe un script PHP para cambiar de día del mes a  nombre del mes.
EJEMPLO: 4  ⇒  April o  Abril*/
	
	$mes = 4;
	$ano = 2017;
	$dia = 4;
	$fecha = date("F", mktime(0, 0, 0, $mes, $dia, $ano));

	echo $mes . " => " . $fecha;
?>
</body>
</html>
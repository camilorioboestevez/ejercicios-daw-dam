<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*13. Escribe un script PHP que incremente un mes a  la fecha introducida.
EJEMPLO: 2012-12-21 ⇒  2013-01-21*/
	
	$masunmes = strtotime('+1 month');
	
	echo date('d-m-Y') . " => ";

	echo date('d-m-Y',$masunmes);

?>
</body>
</html>
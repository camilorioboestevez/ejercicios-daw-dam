<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*11. Escribe un programa PHP que muestre el número del mes previo al mes actual*/

		$menosunmes = strtotime('-1 month');
		echo date('n',$menosunmes);
	
?>
</body>
</html>
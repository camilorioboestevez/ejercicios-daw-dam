<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Fechas</title>
</head>
<body>
<?php
/*9. Escribe un script PHP para convertir una fecha con formato yyyy-mm-dd al formato dd-mm-yyyy.*/

		$formato = date('Y-m-d');
		echo $formato;
		
		$formato2 = date('d-m-Y');
		echo "<br>";
		echo $formato2;
	
?>
</body>
</html>
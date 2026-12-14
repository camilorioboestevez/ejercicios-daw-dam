<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php
/*    13. Muestra por pantalla las tablas de multiplicar de los números del 1 al 10. Una tabla deberá estár separada de la siguiente por una línea en blanco.*/

			for($i=1; $i<=10; $i++){
			
				echo "<br>";
				
				for($j=0; $j<=10; $j++){
					
					echo "$i x $j = " . $i*$j . "<br>";

				}
			}
	
?>
</body>
</html>
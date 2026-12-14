<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php
/*    14. Muestra por pantalla los índices de una matriz 4x4 de la siguiente forma:
       11 12 13 14
       21 22 23 24
       31 32 33 34
       41 42 43 44
*/

			for($i=1; $i<=4; $i++){
				
				for($j=1; $j<=4;$j++){
					
					echo $i;
					echo $j;
					echo " ";

				}
				
				echo "<br>";
			}
	
?>
</body>
</html>
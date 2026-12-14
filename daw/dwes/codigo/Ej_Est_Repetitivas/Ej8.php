<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php
/*    8. Mostrar los números pares anteriores a un número.*/

			$num = 50;

			echo "Número: $num <br>";

			echo "Pares hasta $num: ";

			for($i=2;$i<=$num;$i++){
				
				if($i%2==0){
					
					echo $i . ", ";

				}
			}
	
?>
</body>
</html>
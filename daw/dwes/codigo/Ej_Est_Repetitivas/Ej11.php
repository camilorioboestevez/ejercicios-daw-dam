<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php
/*    11. Sumar los números positivos hasta un número almacenado en una variable. Por ejemplo, si el número es 3, sumar 1+2+3.*/

			$num = 5;
			$suma = 0;

			for($i=1; $i<=$num; $i++){
				
				$suma = $suma +$i;

			}
			
			echo "La Suma de los $num primeros números es: $suma";
	
?>
</body>
</html>
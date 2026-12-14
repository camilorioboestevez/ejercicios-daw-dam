<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php
/*    12. Contar el número de veces que se tira un dado hasta que sale un 6.*/

			$num = 0;
			$cont = 0;
			
			while($num != 6){
				
				$num = rand(1,6);
				$cont++;

			}
			
			echo "Número de tiradas hasta que salga un 6: $cont";
	
?>
</body>
</html>
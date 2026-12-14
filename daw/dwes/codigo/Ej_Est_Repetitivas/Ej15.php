<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php
/*15.Calcular suma de los primos menores que 100.*/

			for($i=1; $i<100; $i++){
				
				$primo = true;
				
				for($j=2; $j<$i; $j++){
					
					if($i%$j==0){
						
						$primo = false;

					}	
				}
				
				if($primo){
					
					$suma+=$i;

				}
			}

			echo "La Suma de los Primos menores de 100 es: $suma";
	
?>
</body>
</html>
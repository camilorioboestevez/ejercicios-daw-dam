<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php
/*16.Calcular suma de los 100 primeros primos.*/

			$i=1;
			$cont=0;
			
			while($cont <100){
				
				$primo = true;

				for($j=2; $j<$i;$j++){
					
					if($i%$j==0){
						
						$primo = false;

					}
				}
				
				if($primo){
					
					$suma+=$i;
					$cont++;

				}
				
				$i++;
			}

			echo "La Suma de los 100 primero Primos es: $suma";
	
?>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php
/*    5. Cálculo de la suma de los pares y producto de los impares de 20 números aleatorios.*/

			$i;
			$sumapares = 0;
			$prodimpares = 1;
			
			for($i=0; $i<20; $i++){
				
				$num = rand(1,10);
				
				if($num%2==0){
					
					$sumapares+=$num;

				}
				
				else{
					
					$prodimpares*=$num;

				}
			}
			
			echo "Suma de números pares: " . $sumapares . "<br>";
			echo "Producto de números impares: " . $prodimpares;
	
?>
</body>
</html>
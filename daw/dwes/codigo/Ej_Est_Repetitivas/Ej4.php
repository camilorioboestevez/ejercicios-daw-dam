<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php

/*    4. Cálculo de la media de 10 números aleatorios (resultado con 2 dígitos decimales)*/

			$i;
			$suma = 0;
			$cont = 0;
			
			for($i=0; $i<10; $i++){
				$num = rand(1,10);
				$suma+=$num;
				$cont++;
			}
			$media = $suma/$cont;
			
			printf("La media es: %.2f", $media);
	
?>
</body>
</html>
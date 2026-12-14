<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Repetitivas</title>
</head>
<body>
<?php
/*    10. Mostrar las letras de la "a" a la "z" [función ord()]*/

			echo "Abecedario:<br>";

			for($i = 97; $i<=122; $i++){
			
				$letra = chr($i);
				
				echo $letra . ", ";

			}
	
?>
</body>
</html>
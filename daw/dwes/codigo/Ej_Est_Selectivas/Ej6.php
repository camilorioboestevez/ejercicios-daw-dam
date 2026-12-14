<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
<?php
/*6. Escribe un script PHP que genere un número entero aleatorio del 1 al 10 y diga si es primo  o   no.*/

			//Opción 1.

			$num = rand(1,10);
			echo "Número Aleatorio: $num";
			echo "<br>";
			$primo = true;
			
			for($i = 2; $i < $num; $i++){
				if($num%$i==0){
					$primo = false;
				}
			}
			if($primo){
				echo "El número ". $num . " es Primo";
			}else{
				echo "El número ". $num . " No es Primo";
			}

echo "<br><br>";

			//Opción 2. Profesor.
			
				//Genero numero
			$numero = rand(1,10);

			//Compruebo si primo
			switch ($numero) {
				case 1:
				case 2:
				case 3:
				case 5:
				case 7:
					$primo = true;
					break;
				case 4:
				case 6:
				case 8:
				case 9:
				case 10:
					$primo = false;
					break;
			}
			// Muestro resultado
			if ($primo)
			{
				echo "$numero es un numero primo";
			}
			else
			{
				echo "$numero no es un numero primo";
			}
	
?>
</body>
</html>
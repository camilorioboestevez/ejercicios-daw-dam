<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
<?php
/*3. Escribe un script que muestre el día de la semana en el que estamos y si forma
parte o no del fin de semana. Si no es fin de semana, debe mostrar cuántos días
faltan  para  que  lo  sea.
EJEMPLO:  monday  no  es  fin  de  semana.  Faltan  5   días!*/

			//Opción 1.
			$diahoy = date('l');

			if(($diahoy == "Saturday") || ($diahoy == "Sunday")){

				echo $fecha . " es fin de semana";
			}
			else{

				$dias = 6-date("w");

				echo $diahoy . " no es fin de semana. Faltan $dias días.";
			}

			echo "<br><br>";

			//Opción 2.
			$diahoy = date('l');

			if(($diahoy == "Saturday") || ($diahoy == "Sunday")){
				echo $diahoy . " es fin de Semana. ";
			}
			else{
				echo $diahoy . " no es fin de Semana. ";
			}
			if($diahoy == "Friday"){
				echo "Falta 1 día.";
			}
			else if($diahoy == "Thursday"){
				echo "Faltan 2 días.";
			}
			else if($diahoy == "Wednesday"){
				echo "Faltan 3 días.";
			}
			else if($diahoy == "Tuesday"){
				echo "Faltan 4 días.";
			}
			else {
				echo "Faltan 5 días.";
			}
	
?>
</body>
</html>
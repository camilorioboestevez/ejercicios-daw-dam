<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
<?php
/*8. Que calcule el sueldo que le corresponde al trabajador de una empresa que cobra
40.000 euros anuales, el programa debe realizar los cálculos en función de los
siguientes  criterios:
a.   Si  lleva  más  de  10  años  en  la  empresa  se  le  aplica  un  aumento  del  10%.
b. Si  lleva  menos  de  10  años  pero  más  que  5   se  le  aplica  un  aumento  del  7%.
c. Si  lleva  menos  de  5   años  pero  más  que  3   se  le  aplica  un  aumento  del  5%.
d.   Si  lleva  menos  de  3   años  se  le  aplica  un  aumento  del  3%.
NOTA:  debes  utlizar  obligatoriamente  el  operador​ +
=​  o   *=*/

			//Opción 1.

			$sueldo_base = 40000;
			$anos = 4;

			if($anos >= 10){
				$sueldo_base+=($sueldo_base*0.10);
			}elseif($anos >= 5){
				$sueldo_base+=($sueldo_base*0.07);
			}elseif($anos >= 3){
				$sueldo_base+=($sueldo_base*0.05);
			}else{
				$sueldo_base+=($sueldo_base*0.03);
			}
			
			echo "Sueldo: $sueldo_base €";

echo "<br><br>";

			//Opción Profesor.
			
			//Iniciar variables
			$sueldo = 40000;
			$anhos = 4;
			echo "El trabajador lleva $anhos años y cobra $sueldo €"."<br/>";

			//Calcular nuevo sueldo
			if ($anhos<3) {
				$sueldo*=1.03;
			}
			elseif ($anhos<5) {
				$sueldo*=1.05;
			}
			elseif ($anhos<10) {
				$sueldo*=1.07;
			}
			else $sueldo*=1.1;

			
			echo "Tras aplicar el aumento, su sueldo es de $sueldo €";
	
?>
</body>
</html>
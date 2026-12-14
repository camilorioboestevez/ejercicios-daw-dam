<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
<?php
/*7. Escribe un script PHP que obtenga y muestre la hora en formato ​ hh:mm:ss ​ e
indique  qué  hora  será  10  segundos  después  (en  el  mismo  formato).
EJEMPLO:  Hora  actual:  11:38:56  ;   Hora  dentro  de  10’’:  11:39:06*/

	//Opción 1. Copiado de Internet.
			echo "Hora actual: " . date('H:i:s') . " ; ";
			echo "Hora dentro de 10 Segundos: " . date( "H:i:s", strtotime('+10 second'));

echo "<br><br>";

			//Opcion 2.
			$hora = date('H');
			$minuto = date('i');
			$segundo = date('s');
			echo "Hora actual: " . $hora . ":" . $minuto . ":" . $segundo . " ; ";
			
			//La hora dentro de 10 segundos:
			
			$segundo+=10;
			if($segundo > 59){
				if($minuto < 59){
					$segundo = ($segundo - 60);
					$minuto+=1;
				}else{
					$hora+=1;
					$minuto = 0;
					$segundo = ($segundo - 60);
				}
			}

			echo "Hora dentro de 10 Segundos: " .$hora . ":";
			if($minuto < 10){
				echo "0" . $minuto;
			}else{
				echo $minuto;
			}
			echo ":";
			if($segundo < 10){
				echo "0" . $segundo;
			}else{
				echo $segundo;
			}

echo "<br><br>";

			//Opción Profesor.
			
			$hora = date("H");
			$min = date("i");
			$seg = date("s");
			echo "Hora actual: $hora:$min:$seg ; Hora dentro de 10 Segundos: ";

			$seg+=10;
			if ($seg>=60)
			{
				$seg -=60;
				$min++;
				if ($min>=60)
				{
					$hora++;
					if ($hora>23) $hora = 0;
				}
			}
			printf("%02d:%02d:%02d",$hora,$min,$seg);

			
//echo printf("%02d:%02d:%02d: $hora,$minuto,$segundo");
	
?>
</body>
</html>
<?php

function devuelve_fecha($dia,$mes,$ano){

	$fecha = strtotime("$ano/$mes/$dia");			
			//Sacamos el día de la semana de esa fecha.
	$dianum = date('N',$fecha);

			//Según sea el dia, se obtiene el nombre.
	switch($dianum){
		case 1: $nombredia = "Lunes";
		break;
		case 2: $nombredia = "Martes";
		break;
		case 3: $nombredia = "Miércoles";
		break;
		case 4: $nombredia = "Jueves";
		break;
		case 5: $nombredia = "Viernes";
		break;
		case 6: $nombredia = "Sábado";
		break;
		case 7: $nombredia = "Domingo";
		break;
	}

			//Según sea el número de mes, se obtiene el nombre.
	switch($mes){
		case 1: $nombremes = "Enero";
		break;
		case 2: $nombremes = "Febrero";
		break;	
		case 3: $nombremes = "Marzo";
		break;
		case 4: $nombremes = "Abril";
		break;
		case 5: $nombremes = "Mayo";
		break;
		case 6: $nombremes = "Junio";
		break;
		case 7: $nombremes = "Julio";
		break;
		case 8: $nombremes = "Agosto";
		break;
		case 9: $nombremes = "Septiembre";
		break;
		case 10: $nombremes = "Octubre";
		break;
		case 11: $nombremes = "Noviembre";
		break;
		case 12: $nombremes = "Diciembre";
		break;
	}

			//Imprimimos la fecha en español.
	$fecha_cast =  "<h2>$nombredia $dia de $nombremes de $ano</h2>";

	return $fecha_cast;

}

function es_bisiesto($ano){

	if((($ano%4 == 0) && ($ano%100 != 0)) || ($ano%400 == 0)){

		$bisiesto = true;

	}
	else{

		$bisiesto = false;
	}

	return $bisiesto;

}

function comprueba_fecha($mes,$dia,$ano){

	$correcto = false;

	$bisiesto = es_bisiesto($ano);
	
	if($ano > 0){

		if(($mes >=1) && ($mes <=12)){


			if(($mes == 1) || ($mes == 3) || ($mes == 5) || ($mes == 7) || ($mes == 8) || ($mes == 10) || ($mes == 12)){

				if(($dia >=1) && ($dia <= 31)){

					$correcto = true;
				}
			}
			else if($mes == 2){

					if($bisiesto){

						if(($dia >=1) && ($dia <= 29)){

							$correcto = true;
						}
					}
					else{

						if(($dia >=1) && ($dia <= 28)){

							$correcto = true;
						}
					}
			}
			else{

				if(($dia >=1) && ($dia <= 30)){

					$correcto = true;
				}
			}	
		}
	}
	return $correcto;
}
?>
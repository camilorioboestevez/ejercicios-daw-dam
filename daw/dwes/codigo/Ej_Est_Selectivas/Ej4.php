<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Estructuras Selectivas</title>
</head>
<body>
<?php
/*4. Haz una página web que muestre la fecha actual en castellano (partiendo de una fecha en inglés) incluyendo el día de la semana, con un formato similar al siguiente: "Miércoles,  13  de  Abril  de  2011".*/

			//Opción 1.
			
			$fecha = strtotime('2017/06/15');
			echo date('l jS \of F Y',$fecha) . "<br>";
			$dia = date('l',$fecha);
			$mes = date('F',$fecha);
			$dianum = date('j',$fecha);
			$ano = date('Y',$fecha);
			
			if($dia == "Monday"){
				$dia = "Lunes";
			}elseif($dia == "Tuesday"){
				$dia = "Martes";
			}elseif($dia == "Wednesday"){
				$dia = "Miércoles";
			}elseif($dia == "Thursday"){
				$dia = "Jueves";
			}elseif($dia == "Friday"){
				$dia = "Viernes";
			}elseif($dia == "Saturday"){
				$dia = "Sábado";
			}else{
				$dia = "Domingo";
			}

			switch($mes){
				case "January":
				$mes = "Enero";
				break;
				case "February":
				$mes = "Febrero";
				break;
				case "March":
				$mes = "Marzo";
				break;
				case "April":
				$mes = "Abril";
				break;
				case "May":
				$mes = "Mayo";
				break;
				case "June":
				$mes = "Junio";
				break;
				case "July":
				$mes = "Julio";
				break;
				case "August":
				$mes = "Agosto";
				break;
				case "September":
				$mes = "Septiembre";
				break;
				case "October":
				$mes = "Octubre";
				break;
				case "November":
				$mes = "Noviembre";
				break;
				case "December":
				$mes = "Diciembre";
				break;
			}
			
			echo $dia . ", " . $dianum . " de " . $mes . " de " . $ano . ".";

echo "<br><br>";

			//Opción Profesor. (No usa la fecha actual).
			
	date_default_timezone_set('Europe/Madrid');
	$numero_mes = date("m");
	$numero_dia_semana = date("N");
	switch($numero_mes){
		case 1: $mes = "Enero";
		break;
		case 2: $mes = "Febrero";
		break;
		case 3: $mes = "Marzo";
		break;
		case 4: $mes = "Abril";
		break;
		case 5: $mes = "Mayo";
		break;
		case 6: $mes = "Junio";
		break;
		case 7: $mes = "Julio";
		break;
		case 8: $mes = "Agosto";
		break;
		case 9: $mes = "Septiembre";
		break;
		case 10: $mes = "Octubre";
		break;
		case 11: $mes = "Noviembre";
		break;
		case 12: $mes = "Diciembre";
		break;
	}
	switch($numero_dia_semana){
		case 1: $dia_semana = "Lunes";
		break;
		case 2: $dia_semana = "Martes";
		break;
		case 3: $dia_semana = "Miércoles";
		break;
		case 4: $dia_semana = "Jueves";
		break;
		case 5: $dia_semana = "Viernes";
		break;
		case 6: $dia_semana = "Sábado";
		break;
		case 7: $dia_semana = "Domingo";
		break;
	}
	print $dia_semana.", ".date("j")." de ".$mes." de ".date("Y");

	
?>
</body>
</html>